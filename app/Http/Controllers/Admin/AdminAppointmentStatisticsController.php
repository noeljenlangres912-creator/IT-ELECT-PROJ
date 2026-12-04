<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class AdminAppointmentStatisticsController extends Controller
{
    private function ensureAdmin()
    {
        if (session('admin_logged_in') !== true) {
            return redirect()->route('admin.admin-login');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $admin = DB::table('admins')
            ->where('id', session('admin_id'))
            ->first();

        $start_date = $request->query('start_date', now()->startOfMonth()->toDateString());
        $end_date = $request->query('end_date', now()->endOfMonth()->toDateString());

        // Total appointments in selected date range
        $total_appointments = DB::table('appointments')
            ->whereBetween('appointment_date', [$start_date, $end_date])
            ->count();

        // Appointments grouped by status
        $status_stats = DB::table('appointments')
            ->select('status', DB::raw('COUNT(*) as count'))
            ->whereBetween('appointment_date', [$start_date, $end_date])
            ->groupBy('status')
            ->get();

        // Appointments grouped by type
        $type_stats = DB::table('appointments')
            ->select('appointment_type', DB::raw('COUNT(*) as count'))
            ->whereBetween('appointment_date', [$start_date, $end_date])
            ->groupBy('appointment_type')
            ->get();

        // Top 10 doctors by appointment count
        $doctor_stats = DB::table('appointments as a')
            ->join('doctors as d', 'a.doctor_id', '=', 'd.id')
            ->select('d.first_name', 'd.last_name', DB::raw('COUNT(a.id) as count'))
            ->whereBetween('a.appointment_date', [$start_date, $end_date])
            ->groupBy('a.doctor_id', 'd.first_name', 'd.last_name')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        // Monthly trend for the last 12 months
        $monthly_trend = DB::table('appointments')
            ->select(
                DB::raw("DATE_FORMAT(appointment_date, '%Y-%m') as month"),
                DB::raw('COUNT(*) as count')
            )
            ->where('appointment_date', '>=', DB::raw('DATE_SUB(CURDATE(), INTERVAL 12 MONTH)'))
            ->groupBy(DB::raw("DATE_FORMAT(appointment_date, '%Y-%m')"))
            ->orderBy('month')
            ->get();

        // Rescheduled appointments in selected range
        $rescheduled_count = DB::table('appointments')
            ->whereNotNull('rescheduled_at')
            ->whereBetween('appointment_date', [$start_date, $end_date])
            ->count();

        // Pending reschedule statistics
        $reschedule_pending_data = DB::table('appointments')
            ->selectRaw("
                COUNT(CASE WHEN status = 'reschedule_pending' THEN 1 END) as reschedule_pending,
                COUNT(*) as total
            ")
            ->whereBetween('appointment_date', [$start_date, $end_date])
            ->first();

        $reschedule_pending_count = (int) ($reschedule_pending_data->reschedule_pending ?? 0);
        $reschedule_pending_rate = ($reschedule_pending_data->total ?? 0) > 0
            ? round(($reschedule_pending_count / $reschedule_pending_data->total) * 100, 2)
            : 0;

        // Pending reschedule requests by patient or doctor
        $reschedule_pending_by_type = DB::table('appointments')
            ->select('reschedule_requested_by', DB::raw('COUNT(*) as count'))
            ->where('status', 'reschedule_pending')
            ->whereBetween('appointment_date', [$start_date, $end_date])
            ->groupBy('reschedule_requested_by')
            ->get();

        // Detailed reschedule-request statistics (table may not exist)
        $reschedule_requests_stats = [
            'total_requests' => 0,
            'pending_requests' => 0,
            'approved_requests' => 0,
            'rejected_requests' => 0,
            'patient_requests' => 0,
            'doctor_requests' => 0,
        ];

        $reschedule_requests_breakdown = collect();

        try {
            $reschedule_requests_stats = DB::table('appointment_reschedule_requests as arr')
                ->join('appointments as a', 'arr.appointment_id', '=', 'a.id')
                ->whereBetween('a.appointment_date', [$start_date, $end_date])
                ->selectRaw("
                    COUNT(*) as total_requests,
                    COUNT(CASE WHEN arr.status = 'pending' THEN 1 END) as pending_requests,
                    COUNT(CASE WHEN arr.status = 'approved' THEN 1 END) as approved_requests,
                    COUNT(CASE WHEN arr.status = 'rejected' THEN 1 END) as rejected_requests,
                    COUNT(CASE WHEN arr.requested_by = 'patient' THEN 1 END) as patient_requests,
                    COUNT(CASE WHEN arr.requested_by = 'doctor' THEN 1 END) as doctor_requests
                ")
                ->first()
                ->toArray();

            $reschedule_requests_breakdown = DB::table('appointment_reschedule_requests as arr')
                ->join('appointments as a', 'arr.appointment_id', '=', 'a.id')
                ->whereBetween('a.appointment_date', [$start_date, $end_date])
                ->select('arr.status', 'arr.requested_by', DB::raw('COUNT(*) as count'))
                ->groupBy('arr.status', 'arr.requested_by')
                ->get();
        } catch (Throwable $e) {
            // Keep the original page behavior: show zero reschedule-request stats
            // when the optional appointment_reschedule_requests table is unavailable.
        }

        // Reschedule status breakdown
        $reschedule_breakdown = DB::table('appointments')
            ->whereBetween('appointment_date', [$start_date, $end_date])
            ->selectRaw("
                COUNT(CASE WHEN status = 'rescheduled' THEN 1 END) as rescheduled,
                COUNT(CASE WHEN status = 'reschedule_pending' THEN 1 END) as reschedule_pending,
                COUNT(CASE WHEN rescheduled_at IS NOT NULL THEN 1 END) as total_rescheduled,
                COUNT(*) as total
            ")
            ->first();

        $total_requests = (int) ($reschedule_requests_stats['total_requests'] ?? 0);
        $approved_requests = (int) ($reschedule_requests_stats['approved_requests'] ?? 0);
        $rejected_requests = (int) ($reschedule_requests_stats['rejected_requests'] ?? 0);
        $pending_requests = (int) ($reschedule_requests_stats['pending_requests'] ?? 0);

        $reschedule_approval_rate = $total_requests > 0
            ? round(($approved_requests / $total_requests) * 100, 2)
            : 0;

        $reschedule_rejection_rate = $total_requests > 0
            ? round(($rejected_requests / $total_requests) * 100, 2)
            : 0;

        // Cancellation rate
        $cancellation_data = DB::table('appointments')
            ->whereBetween('appointment_date', [$start_date, $end_date])
            ->selectRaw("
                COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled,
                COUNT(*) as total
            ")
            ->first();

        $cancellation_rate = ($cancellation_data->total ?? 0) > 0
            ? round(($cancellation_data->cancelled / $cancellation_data->total) * 100, 2)
            : 0;

        // Overall reschedule rate
        $overall_reschedule_rate = ($cancellation_data->total ?? 0) > 0
            ? round((
                (($reschedule_breakdown->rescheduled ?? 0) + $reschedule_pending_count)
                / $cancellation_data->total
            ) * 100, 2)
            : 0;

        // Prepare chart data
        $status_labels = [];
        $status_data = [];
        $status_colors = [
            'pending' => '#FFA500',
            'confirmed' => '#4CAF50',
            'completed' => '#2196F3',
            'cancelled' => '#F44336',
            'no_show' => '#9C27B0',
            'rescheduled' => '#FF9800',
            'reschedule_pending' => '#607D8B',
        ];

        foreach ($status_stats as $stat) {
            $status_labels[] = ucfirst(str_replace('_', ' ', $stat->status));
            $status_data[] = (int) $stat->count;
        }

        $type_labels = [];
        $type_data = [];
        $type_colors = [
            'consultation' => '#4CAF50',
            'follow_up' => '#2196F3',
            'emergency' => '#F44336',
            'routine_checkup' => '#FF9800',
            'specialist_visit' => '#9C27B0',
        ];

        foreach ($type_stats as $stat) {
            $type_labels[] = ucfirst(str_replace('_', ' ', $stat->appointment_type));
            $type_data[] = (int) $stat->count;
        }

        $doctor_labels = [];
        $doctor_data = [];
        foreach ($doctor_stats as $stat) {
            $doctor_labels[] = $stat->first_name . ' ' . $stat->last_name;
            $doctor_data[] = (int) $stat->count;
        }

        $monthly_labels = [];
        $monthly_data = [];
        foreach ($monthly_trend as $stat) {
            $monthly_labels[] = date('M Y', strtotime($stat->month . '-01'));
            $monthly_data[] = (int) $stat->count;
        }

        return view('admin.appointment-statistic', compact(
            'admin',
            'start_date',
            'end_date',
            'total_appointments',
            'status_stats',
            'type_stats',
            'doctor_stats',
            'monthly_trend',
            'rescheduled_count',
            'reschedule_pending_count',
            'reschedule_pending_rate',
            'reschedule_pending_by_type',
            'reschedule_requests_stats',
            'reschedule_requests_breakdown',
            'total_requests',
            'approved_requests',
            'rejected_requests',
            'pending_requests',
            'reschedule_approval_rate',
            'reschedule_rejection_rate',
            'reschedule_breakdown',
            'cancellation_rate',
            'overall_reschedule_rate',
            'status_labels',
            'status_data',
            'status_colors',
            'type_labels',
            'type_data',
            'type_colors',
            'doctor_labels',
            'doctor_data',
            'monthly_labels',
            'monthly_data'
        ));
    }
}
