<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Throwable;

class AppointmentStatusController extends Controller
{
    /**
     * Get the currently authenticated patient.
     */
    private function patientId(): ?int
    {
        if (
            !session('logged_in') ||
            session('user_type') !== 'patient' ||
            !session('user_id')
        ) {
            return null;
        }

        return (int) session('user_id');
    }

    /**
     * Display patient's appointments and pending requests.
     */
    public function index()
    {
        $patientId = $this->patientId();

        if (!$patientId) {
            return redirect()->route('custom.login.page');
        }

        $appointments = DB::table('appointments as a')
            ->join('doctors as d', 'a.doctor_id', '=', 'd.id')
            ->join('doctor_categories as dc', 'd.category_id', '=', 'dc.id')
            ->leftJoin('appointment_reschedule_requests as arr', function ($join) {
                $join->on('a.id', '=', 'arr.appointment_id')
                    ->where('arr.status', '=', 'pending');
            })
            ->where('a.patient_id', $patientId)
            ->orderByDesc('a.appointment_date')
            ->orderByDesc('a.appointment_time')
            ->select(
                'a.*',
                'd.first_name as doctor_first_name',
                'd.last_name as doctor_last_name',
                'd.phone_number as doctor_phone',
                'd.profile_picture',
                'dc.category_name',
                'arr.id as reschedule_request_id',
                'arr.requested_by as reschedule_requested_by',
                'arr.new_date as reschedule_new_date',
                'arr.new_time as reschedule_new_time',
                'arr.reason as reschedule_reason',
                'arr.status as reschedule_status',
                'arr.requested_at as reschedule_requested_at'
            )
            ->get();

        $doctors = DB::table('doctors as d')
            ->leftJoin('doctor_categories as dc', 'd.category_id', '=', 'dc.id')
            ->select(
                'd.id',
                'd.first_name',
                'd.last_name',
                'dc.category_name'
            )
            ->orderBy('d.first_name')
            ->get();

        return view('patients.appointment-status', [
            'appointments' => $appointments,
            'doctors' => $doctors,
            'message' => session('success'),
            'error' => session('error'),
        ]);
    }

    /**
     * Cancel an appointment.
     */
    public function cancel(Request $request)
    {
        $patientId = $this->patientId();

        if (!$patientId) {
            return redirect()->route('custom.login.page');
        }

        $data = $request->validate([
            'appointment_id' => ['required', 'integer'],
        ]);

        $appointment = DB::table('appointments')
            ->where('id', $data['appointment_id'])
            ->where('patient_id', $patientId)
            ->whereIn('status', ['pending', 'confirmed', 'rescheduled'])
            ->first();

        if (!$appointment) {
            return back()->with(
                'error',
                'Invalid appointment or cannot be cancelled.'
            );
        }

        DB::transaction(function () use ($appointment, $patientId) {

            DB::table('appointments')
                ->where('id', $appointment->id)
                ->where('patient_id', $patientId)
                ->update([
                    'status' => 'cancelled',
                    'updated_at' => now(),
                ]);

            DB::table('notifications')->insert([
                'patient_id' => $patientId,
                'appointment_id' => $appointment->id,
                'title' => 'Appointment Cancelled',
                'message' => 'Your appointment has been cancelled.',
                'type' => 'appointment_cancelled',
                'is_read' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Appointment cancelled successfully!'
        );
    }

    /**
     * Patient submits a reschedule request.
     */
    public function requestReschedule(Request $request)
    {
        $patientId = $this->patientId();

        if (!$patientId) {
            return redirect()->route('custom.login.page');
        }

        $data = $request->validate([
            'appointment_id' => ['required', 'integer'],
            'new_date' => ['required', 'date', 'after:today'],
            'new_time' => ['required', 'date_format:H:i'],
            'reschedule_reason' => ['required', 'string', 'max:2000'],
        ]);

        $appointment = DB::table('appointments')
            ->where('id', $data['appointment_id'])
            ->where('patient_id', $patientId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();

        if (!$appointment) {
            return back()->with('error', 'Invalid appointment.');
        }

        $alreadyPending = DB::table('appointment_reschedule_requests')
            ->where('appointment_id', $appointment->id)
            ->where('status', 'pending')
            ->exists();

        if ($alreadyPending) {
            return back()->with(
                'error',
                'A reschedule request is already pending.'
            );
        }

        DB::transaction(function () use ($data, $appointment, $patientId) {

            DB::table('appointment_reschedule_requests')->insert([
                'appointment_id' => $appointment->id,
                'requested_by' => 'patient',
                'requested_by_id' => $patientId,
                'new_date' => $data['new_date'],
                'new_time' => $data['new_time'],
                'reason' => $data['reschedule_reason'],
                'status' => 'pending',
                'requested_at' => now(),
            ]);

            DB::table('appointments')
                ->where('id', $appointment->id)
                ->where('patient_id', $patientId)
                ->update([
                    'status' => 'reschedule_pending',
                    'reschedule_requested_by' => 'patient',
                    'reschedule_pending_approval' => 1,
                    'updated_at' => now(),
                ]);
        });

        return back()->with(
            'success',
            'Reschedule request submitted successfully!'
        );
    }

    /**
     * Patient approves a reschedule request submitted by a doctor.
     */
    public function approveReschedule(Request $request)
    {
        $patientId = $this->patientId();

        if (!$patientId) {
            return redirect()->route('custom.login.page');
        }

        $data = $request->validate([
            'request_id' => ['required', 'integer'],
        ]);

        $reschedule = DB::table('appointment_reschedule_requests as arr')
            ->join('appointments as a', 'arr.appointment_id', '=', 'a.id')
            ->where('arr.id', $data['request_id'])
            ->where('arr.status', 'pending')
            ->where('arr.requested_by', 'doctor')
            ->where('a.patient_id', $patientId)
            ->select(
                'arr.*',
                'a.appointment_date',
                'a.appointment_time',
                'a.doctor_id',
                'a.patient_id'
            )
            ->first();

        if (!$reschedule) {
            return back()->with(
                'error',
                'Reschedule request not found or unauthorized.'
            );
        }

        DB::transaction(function () use ($reschedule, $patientId) {

            // Update appointment date AND time.
            DB::table('appointments')
                ->where('id', $reschedule->appointment_id)
                ->where('patient_id', $patientId)
                ->update([
                    'rescheduled_from_date' => $reschedule->appointment_date,
                    'rescheduled_from_time' => $reschedule->appointment_time,
                    'appointment_date' => $reschedule->new_date,
                    'appointment_time' => $reschedule->new_time,
                    'reschedule_reason' => $reschedule->reason,
                    'reschedule_requested_by' => 'doctor',
                    'reschedule_pending_approval' => 0,
                    'reschedule_approved_by' => 'patient',
                    'reschedule_approved_at' => now(),
                    
                    'updated_at' => now(),
                ]);

            // Mark the request as approved.
            DB::table('appointment_reschedule_requests')
                ->where('id', $reschedule->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'approved',
                    'approved_by' => 'patient',
                    'approved_by_id' => $patientId,
                    'approved_at' => now(),
                ]);

            // Notify the patient.
            DB::table('notifications')->insert([
                'patient_id' => $patientId,
                'appointment_id' => $reschedule->appointment_id,
                'title' => 'Appointment Rescheduled',
                'message' => 'You approved the new appointment schedule.',
                'type' => 'appointment_rescheduled',
                'is_read' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        // Notify doctor, if the notifications table supports doctor recipients.
        $this->notifyDoctor(
            (int) $reschedule->doctor_id,
            (int) $reschedule->appointment_id,
            'Reschedule Request Approved',
            'The patient approved your proposed appointment date and time.',
            'doctor_reschedule_approved'
        );

        return back()->with(
            'success',
            'Reschedule request approved! Your appointment date and time have been updated.'
        );
    }

    /**
     * Patient rejects a reschedule request submitted by a doctor.
     */
    public function rejectReschedule(Request $request)
    {
        $patientId = $this->patientId();

        if (!$patientId) {
            return redirect()->route('custom.login.page');
        }

        $data = $request->validate([
            'request_id' => ['required', 'integer'],
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ]);

        $reschedule = DB::table('appointment_reschedule_requests as arr')
            ->join('appointments as a', 'arr.appointment_id', '=', 'a.id')
            ->where('arr.id', $data['request_id'])
            ->where('arr.status', 'pending')
            ->where('arr.requested_by', 'doctor')
            ->where('a.patient_id', $patientId)
            ->select(
                'arr.*',
                'a.status as appointment_status',
                'a.doctor_id',
                'a.patient_id'
            )
            ->first();

        if (!$reschedule) {
            return back()->with(
                'error',
                'Reschedule request not found or unauthorized.'
            );
        }

        DB::transaction(function () use ($reschedule, $data, $patientId) {

            // Mark the request as rejected.
            DB::table('appointment_reschedule_requests')
                ->where('id', $reschedule->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'rejected',
                    'rejected_by' => 'patient',
                    'rejected_by_id' => $patientId,
                    'rejected_at' => now(),
                    'rejection_reason' => $data['rejection_reason'],
                ]);

            // Keep the original appointment date and time unchanged.
            DB::table('appointments')
                ->where('id', $reschedule->appointment_id)
                ->where('patient_id', $patientId)
                ->update([
                    'status' => $reschedule->appointment_status,
                    'reschedule_requested_by' => null,
                    'reschedule_pending_approval' => 0,
                    'reschedule_rejected_by' => 'patient',
                    'reschedule_rejected_at' => now(),
                    'reschedule_rejection_reason' => $data['rejection_reason'],
                    'updated_at' => now(),
                ]);

            // Notify the patient that the rejection was recorded.
            DB::table('notifications')->insert([
                'patient_id' => $patientId,
                'appointment_id' => $reschedule->appointment_id,
                'title' => 'Reschedule Request Rejected',
                'message' => 'You rejected the proposed appointment schedule. Your original appointment schedule remains unchanged.',
                'type' => 'appointment_reschedule_rejected',
                'is_read' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        // Notify doctor, if the notifications table supports doctor recipients.
        $this->notifyDoctor(
            (int) $reschedule->doctor_id,
            (int) $reschedule->appointment_id,
            'Reschedule Request Rejected',
            'The patient rejected your proposed appointment schedule. The original appointment schedule remains unchanged. Reason: ' . $data['rejection_reason'],
            'doctor_reschedule_rejected'
        );

        return back()->with(
            'success',
            'Reschedule request rejected. Your original appointment date and time remain unchanged.'
        );
    }

    /**
     * Notify the doctor only if the notifications table has a supported
     * doctor-recipient column. This avoids inserting a doctor notification
     * into a patient-only notification table.
     */
    private function notifyDoctor(
        int $doctorId,
        int $appointmentId,
        string $title,
        string $message,
        string $type
    ): void {
        try {
            if (!Schema::hasTable('notifications')) {
                return;
            }

            $columns = Schema::getColumnListing('notifications');

            $notification = [
                'patient_id' => null,
                'appointment_id' => $appointmentId,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'is_read' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (in_array('doctor_id', $columns, true)) {
                $notification['doctor_id'] = $doctorId;
            } elseif (
                in_array('user_id', $columns, true) &&
                in_array('user_type', $columns, true)
            ) {
                $notification['user_id'] = $doctorId;
                $notification['user_type'] = 'doctor';
            } else {
                // The current table does not support doctor notifications.
                return;
            }

            DB::table('notifications')->insert($notification);

        } catch (Throwable $e) {
            // Do not undo the patient's approval/rejection if doctor
            // notification storage is not configured yet.
            Log::error('Doctor notification could not be saved: ' . $e->getMessage());
        }
    }
}