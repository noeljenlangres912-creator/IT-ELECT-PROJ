<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;

class AdminAppointmentController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(session('user_id') && session('user_type') === 'admin', 403);
    }

    public function index()
    {
        $this->ensureAdmin();

        $has_medical_record = Schema::hasColumn('appointments', 'medical_record');
        $has_medical_prescription = Schema::hasColumn('appointments', 'medical_prescription');
        $has_diagnostics = Schema::hasColumn('appointments', 'diagnostics');
        $has_treatment = Schema::hasColumn('appointments', 'treatment');

        $appointments = DB::table('appointments as a')
            ->join('patients as p', 'a.patient_id', '=', 'p.id')
            ->leftJoin('appointment_reschedule_requests as arr', function ($join) {
                $join->on('a.id', '=', 'arr.appointment_id')
                    ->where('arr.status', '=', 'pending');
            })
            ->where('a.status', '!=', 'completed')
            ->select([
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
                'arr.requested_at as reschedule_requested_at',
            ])
            ->orderByDesc('a.appointment_date')
            ->orderByDesc('a.created_at')
            ->get();

        $chartStatusCounts = [
            'pending' => 0, 'confirmed' => 0, 'completed' => 0,
            'cancelled' => 0, 'no_show' => 0, 'rescheduled' => 0,
            'reschedule_pending' => 0,
        ];

        DB::table('appointments')
            ->select('status', DB::raw('COUNT(*) as cnt'))
            ->groupBy('status')
            ->get()
            ->each(function ($row) use (&$chartStatusCounts) {
                if (array_key_exists($row->status, $chartStatusCounts)) {
                    $chartStatusCounts[$row->status] = (int) $row->cnt;
                }
            });

        $chartOrder = [
            ['pending', 'Pending', '#ffc107'],
            ['confirmed', 'Confirmed', '#28a745'],
            ['completed', 'Completed', '#17a2b8'],
            ['cancelled', 'Cancelled', '#dc3545'],
            ['no_show', 'No Show', '#6f42c1'],
            ['rescheduled', 'Rescheduled', '#fd7e14'],
            ['reschedule_pending', 'Reschedule pending', '#20c997'],
        ];

        $chart_pie_labels = $chart_pie_data = $chart_pie_colors = [];
        foreach ($chartOrder as [$key, $label, $color]) {
            if (($chartStatusCounts[$key] ?? 0) > 0) {
                $chart_pie_labels[] = $label;
                $chart_pie_data[] = $chartStatusCounts[$key];
                $chart_pie_colors[] = $color;
            }
        }

        return view('admin-appointments', compact(
            'appointments', 'has_medical_record', 'has_medical_prescription',
            'has_diagnostics', 'has_treatment', 'chart_pie_labels',
            'chart_pie_data', 'chart_pie_colors'
        ));
    }

    public function update(Request $request)
    {
        $this->ensureAdmin();
        $action = $request->input('action');
        $appointmentId = (int) $request->input('appointment_id');

        $appointment = DB::table('appointments')
            ->where('id', $appointmentId)
            ->first();

        if (in_array($action, ['confirm', 'cancel', 'no_show'], true)) {
            abort_unless($appointment, 404);
            $newStatus = [
                'confirm' => 'confirmed',
                'cancel' => 'cancelled',
                'no_show' => 'no_show',
            ][$action];

            DB::table('appointments')->where('id', $appointmentId)->update(['status' => $newStatus]);

            // Add your Laravel notification service/event here to preserve the
            // old createAppointmentStatusNotification() behavior.
            return back()->with('success', [
                'confirmed' => 'Appointment confirmed successfully!',
                'cancelled' => 'Appointment cancelled successfully!',
                'no_show' => 'Appointment marked as no show!',
            ][$newStatus]);
        }

        if ($action === 'complete') {
            abort_unless($appointment, 404);
            $hasRecord = Schema::hasColumn('appointments', 'medical_record');
            $hasPrescription = Schema::hasColumn('appointments', 'medical_prescription');
            $hasDiagnostics = Schema::hasColumn('appointments', 'diagnostics');
            $hasTreatment = Schema::hasColumn('appointments', 'treatment');
            $request->validate([
                'medical_record' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,gif|max:10240',
                'medical_prescription' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,gif|max:10240',
            ]);
            $folder = public_path('uploads/appointment_documents');
            File::ensureDirectoryExists($folder);
            $updates = ['status' => 'completed', 'notes' => $request->input('notes', '')];

            if ($hasRecord) {
                if ($request->hasFile('medical_record')) {
                    $file = $request->file('medical_record');
                    $file->isValid() || abort(422, 'Medical record upload failed.');
                    $name = 'medical_record_'.$appointmentId.'_'.Str::uuid().'.'.$file->getClientOriginalExtension();
                    $file->move($folder, $name);
                    $updates['medical_record'] = $name;
                } elseif (empty($appointment->medical_record) && in_array($appointment->status, ['confirmed', 'rescheduled'], true)) {
                    return back()->with('error', 'Please upload a medical record (REQUIRED) before marking this appointment as completed.');
                }
            }

            if ($hasPrescription && $request->hasFile('medical_prescription')) {
                $file = $request->file('medical_prescription');
                $file->isValid() || abort(422, 'Prescription upload failed.');
                $name = 'medical_prescription_'.$appointmentId.'_'.Str::uuid().'.'.$file->getClientOriginalExtension();
                $file->move($folder, $name);
                $updates['medical_prescription'] = $name;
            }
            if ($hasDiagnostics) $updates['diagnostics'] = $request->input('diagnostics', '');
            if ($hasTreatment) $updates['treatment'] = $request->input('treatment', '');

            DB::table('appointments')->where('id', $appointmentId)->update($updates);
            // Add your Laravel notification service/event here.
            return back()->with('success', 'Appointment marked as completed!');
        }

        if ($action === 'save_notes') {
            abort_unless($appointment, 404);
            if (!in_array($appointment->status, ['confirmed', 'rescheduled'], true)) {
                return back()->with('error', 'You can only add notes to confirmed or rescheduled appointments.');
            }
            $updates = ['notes' => trim($request->input('notes', ''))];
            if (Schema::hasColumn('appointments', 'diagnostics')) $updates['diagnostics'] = trim($request->input('diagnostics', ''));
            if (Schema::hasColumn('appointments', 'treatment')) $updates['treatment'] = trim($request->input('treatment', ''));
            DB::table('appointments')->where('id', $appointmentId)->update($updates);
            return back()->with('success', 'Clinical notes saved successfully.');
        }

        // These three actions previously relied on reschedule_helpers.php.
        // That helper file was not included with the uploaded page, so its
        // database rules must be ported before these actions can be enabled.
        if (in_array($action, ['request_reschedule', 'approve_reschedule', 'reject_reschedule'], true)) {
            return back()->with('error', 'Reschedule actions need the Laravel conversion of reschedule_helpers.php.');
        }

        return back()->with('error', 'Unknown appointment action.');
    }

    public static function statusBadgeClass(string $status): string
    {
        return match ($status) {
            'pending' => 'status-pending',
            'confirmed' => 'status-confirmed',
            'cancelled', 'no_show' => 'status-cancelled',
            'completed' => 'status-completed',
            default => 'status-pending',
        };
    }

    public static function statusIcon(string $status): string
    {
        return match ($status) {
            'pending' => 'fas fa-clock',
            'confirmed' => 'fas fa-check-circle',
            'cancelled' => 'fas fa-times-circle',
            'completed' => 'fas fa-check-double',
            'no_show' => 'fas fa-user-times',
            default => 'fas fa-clock',
        };
    }
}
