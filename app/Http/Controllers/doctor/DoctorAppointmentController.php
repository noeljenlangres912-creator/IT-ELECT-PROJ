<?php

namespace App\Http\Controllers\doctor;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Throwable;

class DoctorAppointmentController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id') || session('user_type') !== 'doctor') {
    return redirect()->route('login')
        ->with('error', 'Please log in as a doctor.');
}

        $doctorId = (int) session('user_id');

        $appointments = DB::table('appointments as a')
            ->join('patients as p', 'a.patient_id', '=', 'p.id')
            ->leftJoin('appointment_reschedule_requests as arr', function ($join) {
                $join->on('a.id', '=', 'arr.appointment_id')
                    ->where('arr.status', '=', 'pending');
            })
            ->where('a.doctor_id', $doctorId)
            ->where('a.status', '!=', 'completed')
            ->orderByDesc('a.appointment_date')
            ->orderByDesc('a.created_at')
            ->select(
                'a.*',
                'p.first_name as patient_first_name',
                'p.last_name as patient_last_name',
                'p.email as patient_email',
                'p.profile_picture',
                'arr.id as reschedule_request_id',
                'arr.new_date as reschedule_new_date',
                'arr.new_time as reschedule_new_time',
                'arr.reason as reschedule_reason',
                'arr.status as reschedule_status',
                'arr.requested_at as reschedule_requested_at'
            )
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();

        $has_medical_record = Schema::hasColumn('appointments', 'medical_record');
        $has_medical_prescription = Schema::hasColumn('appointments', 'medical_prescription');
        $has_diagnostics = Schema::hasColumn('appointments', 'diagnostics');
        $has_treatment = Schema::hasColumn('appointments', 'treatment');

        $chart_status_counts = [
            'pending' => 0,
            'confirmed' => 0,
            'completed' => 0,
            'cancelled' => 0,
            'no_show' => 0,
            'rescheduled' => 0,
            'reschedule_pending' => 0
        ];

        foreach (
            DB::table('appointments')
                ->select('status', DB::raw('COUNT(*) as cnt'))
                ->where('doctor_id', $doctorId)
                ->groupBy('status')
                ->get() as $row
        ) {
            if (array_key_exists($row->status, $chart_status_counts)) {
                $chart_status_counts[$row->status] = (int) $row->cnt;
            }
        }

        $chart_pie_order = [
            ['pending', 'Pending', '#ffc107'],
            ['confirmed', 'Confirmed', '#28a745'],
            ['completed', 'Completed', '#17a2b8'],
            ['cancelled', 'Cancelled', '#dc3545'],
            ['no_show', 'No Show', '#6f42c1'],
            ['rescheduled', 'Rescheduled', '#fd7e14'],
            ['reschedule_pending', 'Reschedule pending', '#20c997']
        ];

        $chart_pie_labels = [];
        $chart_pie_data = [];
        $chart_pie_colors = [];

        foreach ($chart_pie_order as $row) {
            $n = $chart_status_counts[$row[0]] ?? 0;

            if ($n > 0) {
                $chart_pie_labels[] = $row[1];
                $chart_pie_data[] = $n;
                $chart_pie_colors[] = $row[2];
            }
        }

        return view('doctor.doctors-appointment', compact(
            'appointments',
            'has_medical_record',
            'has_medical_prescription',
            'has_diagnostics',
            'has_treatment',
            'chart_pie_labels',
            'chart_pie_data',
            'chart_pie_colors'
        ));
    }

    public function update(Request $request)
    {
        if (!session()->has('user_id') || session('user_type') !== 'doctor') {
            return redirect()->route('login')
                ->with('error', 'Please log in as a doctor.');
        }

        $doctorId = (int) session('user_id');
        $action = $request->input('action');
        $appointmentId = (int) $request->input('appointment_id', 0);

        try {

            // CONFIRM, CANCEL, OR MARK AS NO SHOW
            if (in_array($action, ['confirm', 'cancel', 'no_show'], true)) {

                $appointment = DB::table('appointments')
                    ->where('id', $appointmentId)
                    ->where('doctor_id', $doctorId)
                    ->first();

                if (!$appointment) {
                    return back()->with('error', 'Invalid appointment.');
                }

                $newStatus = [
                    'confirm' => 'confirmed',
                    'cancel' => 'cancelled',
                    'no_show' => 'no_show'
                ][$action];

                DB::table('appointments')
                    ->where('id', $appointmentId)
                    ->where('doctor_id', $doctorId)
                    ->update(['status' => $newStatus]);

                $this->notifyStatus(
                    $appointmentId,
                    $appointment->status,
                    $newStatus
                );

                $msg = [
                    'confirm' => 'Appointment confirmed successfully!',
                    'cancel' => 'Appointment cancelled successfully!',
                    'no_show' => 'Appointment marked as no show!'
                ][$action];

                return back()->with('success', $msg);
            }

            // COMPLETE APPOINTMENT
            if ($action === 'complete') {

                $appointment = DB::table('appointments')
                    ->where('id', $appointmentId)
                    ->where('doctor_id', $doctorId)
                    ->first();

                if (!$appointment) {
                    return back()->with('error', 'Invalid appointment.');
                }

                $hasRecord = Schema::hasColumn('appointments', 'medical_record');
                $hasPrescription = Schema::hasColumn('appointments', 'medical_prescription');

                if (
                    $hasRecord &&
                    in_array($appointment->status, ['confirmed', 'rescheduled'], true) &&
                    empty($appointment->medical_record) &&
                    !$request->hasFile('medical_record')
                ) {
                    return back()->with(
                        'error',
                        'Please upload a medical record (REQUIRED) before marking this appointment as completed.'
                    );
                }

                $updates = [
                    'status' => 'completed',
                    'notes' => trim((string) $request->input('notes', ''))
                ];

                foreach (['diagnostics', 'treatment'] as $field) {
                    if (Schema::hasColumn('appointments', $field)) {
                        $updates[$field] = trim((string) $request->input($field, ''));
                    }
                }

                foreach (['medical_record', 'medical_prescription'] as $field) {

                    if (
                        ($field === 'medical_record' && !$hasRecord) ||
                        ($field === 'medical_prescription' && !$hasPrescription)
                    ) {
                        continue;
                    }

                    if ($request->hasFile($field)) {

                        $file = $request->file($field);

                        $request->validate([
                            $field => 'file|mimes:pdf,doc,docx,jpg,jpeg,png,gif|max:10240'
                        ]);

                        $name = $field . '_' . $appointmentId . '_' .
                            time() . '_' . Str::random(8) . '.' .
                            $file->getClientOriginalExtension();

                        if (!is_dir(public_path('uploads/appointment_documents'))) {
                            mkdir(public_path('uploads/appointment_documents'), 0775, true);
                        }

                        $file->move(
                            public_path('uploads/appointment_documents'),
                            $name
                        );

                        $updates[$field] = $name;

                    } elseif (!empty($appointment->$field)) {
                        $updates[$field] = $appointment->$field;
                    }
                }

                DB::table('appointments')
                    ->where('id', $appointmentId)
                    ->where('doctor_id', $doctorId)
                    ->update($updates);

                $this->notifyStatus(
                    $appointmentId,
                    $appointment->status,
                    'completed'
                );

                return back()->with(
                    'success',
                    'Appointment marked as completed!'
                );
            }

            // SAVE CLINICAL NOTES
            if ($action === 'save_notes') {

                $appointment = DB::table('appointments')
                    ->where('id', $appointmentId)
                    ->where('doctor_id', $doctorId)
                    ->first();

                if (
                    !$appointment ||
                    !in_array($appointment->status, ['confirmed', 'rescheduled'], true)
                ) {
                    return back()->with(
                        'error',
                        'You can only add notes to confirmed or rescheduled appointments.'
                    );
                }

                $updates = [
                    'notes' => trim((string) $request->input('notes', ''))
                ];

                foreach (['diagnostics', 'treatment'] as $field) {
                    if (Schema::hasColumn('appointments', $field)) {
                        $updates[$field] = trim((string) $request->input($field, ''));
                    }
                }

                DB::table('appointments')
                    ->where('id', $appointmentId)
                    ->where('doctor_id', $doctorId)
                    ->update($updates);

                return redirect()
                    ->route('doctor.appointments')
                    ->with('success', 'Clinical notes saved successfully.');
            }

            // DOCTOR REQUESTS A NEW APPOINTMENT DATE AND TIME
           
// DOCTOR REQUESTS A NEW APPOINTMENT DATE AND TIME
if ($action === 'request_reschedule') {

    $validated = $request->validate([
        'new_date' => 'required|date|after_or_equal:today',
        'new_time' => 'required|date_format:H:i',
        'reschedule_reason' => 'required|string|max:1000',
    ]);

    $appointment = DB::table('appointments')
        ->where('id', $appointmentId)
        ->where('doctor_id', $doctorId)
        ->first();

    if (!$appointment) {
        return back()->with('error', 'Invalid appointment.');
    }

    $existingRequest = DB::table('appointment_reschedule_requests')
        ->where('appointment_id', $appointmentId)
        ->where('status', 'pending')
        ->exists();

    if ($existingRequest) {
        return back()->with(
            'error',
            'There is already a pending reschedule request for this appointment.'
        );
    }

    $newTime = $validated['new_time'];
    $newDate = $validated['new_date'];
    $reason = $validated['reschedule_reason'];

    DB::transaction(function () use (
        $appointment,
        $appointmentId,
        $doctorId,
        $newDate,
        $newTime,
        $reason
    ) {

        // Save the reschedule request.
        DB::table('appointment_reschedule_requests')->insert([
            'appointment_id' => $appointmentId,
            'requested_by' => 'doctor',
            'requested_by_id' => $doctorId,
            'new_date' => $newDate,
            'new_time' => $newTime,
            'reason' => $reason,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        // Prepare notification details.
        $date = Carbon::parse($newDate)->format('F d, Y');

        $time = Carbon::createFromFormat('H:i', $newTime)
            ->format('h:i A');

        // Notify the patient.
        DB::table('notifications')->insert([
            'patient_id' => $appointment->patient_id,
            'appointment_id' => $appointmentId,
            'title' => 'Appointment Reschedule Request',
            'message' => "Your doctor has requested to reschedule your appointment to {$date} at {$time}. Reason: {$reason} Please approve or reject this request.",
            'type' => 'appointment_reschedule_request',
            'is_read' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    });

    return redirect()
        ->route('doctor.appointments')
        ->with(
            'success',
            'Reschedule request submitted successfully! The patient has been notified and must approve or reject it.'
        );
}


            // DOCTOR APPROVES OR REJECTS A PATIENT'S RESCHEDULE REQUEST
            if (
                $action === 'approve_reschedule' ||
                $action === 'reject_reschedule'
            ) {

                $requestId = (int) $request->input('request_id');

                $reschedule = DB::table('appointment_reschedule_requests')
                    ->where('id', $requestId)
                    ->where('status', 'pending')
                    ->first();

                if (!$reschedule) {
                    return back()->with(
                        'error',
                        'Reschedule request not found.'
                    );
                }

                $appointment = DB::table('appointments')
                    ->where('id', $reschedule->appointment_id)
                    ->where('doctor_id', $doctorId)
                    ->first();

                if (!$appointment) {
                    return back()->with('error', 'Invalid appointment.');
                }

                if ($action === 'approve_reschedule') {

                    DB::transaction(function () use (
                        $appointment,
                        $reschedule,
                        $requestId
                    ) {

                        // Update BOTH date and time.
                        DB::table('appointments')
                            ->where('id', $appointment->id)
                            ->update([
                                'appointment_date' => $reschedule->new_date,
                                'appointment_time' => $reschedule->new_time,
                                'status' => 'rescheduled'
                            ]);

                        DB::table('appointment_reschedule_requests')
                            ->where('id', $requestId)
                            ->update([
                                'status' => 'approved'
                            ]);

                        // Notify patient.
                        DB::table('notifications')->insert([
                            'patient_id' => $appointment->patient_id,
                            'appointment_id' => $appointment->id,
                            'title' => 'Reschedule Request Approved',
                            'message' => 'Your appointment reschedule request has been approved by the doctor.',
                            'type' => 'appointment_reschedule_approved',
                            'is_read' => 0,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    });

                    return redirect()
                        ->route('doctor.appointments')
                        ->with(
                            'success',
                            'Reschedule request approved! Appointment has been rescheduled.'
                        );
                }

                DB::transaction(function () use (
                    $appointment,
                    $requestId,
                    $request
                ) {

                    DB::table('appointment_reschedule_requests')
                        ->where('id', $requestId)
                        ->update([
                            'status' => 'rejected',
                            'rejection_reason' => $request->input(
                                'rejection_reason',
                                'No reason provided'
                            )
                        ]);

                    // Notify patient.
                    DB::table('notifications')->insert([
                        'patient_id' => $appointment->patient_id,
                        'appointment_id' => $appointment->id,
                        'title' => 'Reschedule Request Rejected',
                        'message' => 'Your appointment reschedule request has been rejected by the doctor.',
                        'type' => 'appointment_reschedule_rejected',
                        'is_read' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                });

                return redirect()
                    ->route('doctor.appointments')
                    ->with('success', 'Reschedule request rejected.');
            }

            return back()->with('error', 'Invalid action.');

        } catch (Throwable $e) {

    report($e);

    return back()->with(
        'error',
        $e->getMessage()
    );
}
    }

   
private function notifyStatus(
    int $appointmentId,
    string $oldStatus,
    string $newStatus
): void {

    $appointment = DB::table('appointments')
        ->where('id', $appointmentId)
        ->first();

    if (!$appointment) {
        return;
    }

    $messages = [
        'confirmed' => [
            'title' => 'Appointment Confirmed',
            'message' => 'Your doctor has confirmed your appointment.',
            'type' => 'appointment_confirmed',
        ],

        'cancelled' => [
            'title' => 'Appointment Cancelled',
            'message' => 'Your doctor has cancelled your appointment.',
            'type' => 'appointment_cancelled',
        ],

        'no_show' => [
            'title' => 'Appointment Marked as No Show',
            'message' => 'Your appointment has been marked as no show by your doctor.',
            'type' => 'appointment_no_show',
        ],

        'completed' => [
            'title' => 'Appointment Completed',
            'message' => 'Your doctor has marked your appointment as completed.',
            'type' => 'appointment_completed',
        ],
    ];

    if (!isset($messages[$newStatus])) {
        return;
    }

    $notification = $messages[$newStatus];

    DB::table('notifications')->insert([
        'patient_id' => $appointment->patient_id,
        'appointment_id' => $appointmentId,
        'title' => $notification['title'],
        'message' => $notification['message'],
        'type' => $notification['type'],
        'is_read' => 0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

}