<?php

namespace App\Http\Controllers\doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DoctorDashboardController extends Controller
{
    public function index()
    {
        // Check if logged in as a doctor
        if (!session()->has('user_id') || session('user_type') !== 'doctor') {
            return redirect('/')->with('error', 'Please login as a doctor.');
        }

        $doctorId = session('user_id');

        // Get unread notifications for this doctor
$unreadNotificationsCount = DB::table('notifications')
    ->where('doctor_id', $doctorId)
    ->where('is_read', 0)
    ->count();

        // Get doctor information
        $doctor = DB::table('doctors as d')
            ->leftJoin('doctor_categories as dc', 'd.category_id', '=', 'dc.id')
            ->select('d.*', 'dc.category_name')
            ->where('d.id', $doctorId)
            ->first();

        if (!$doctor) {
            session()->forget(['user_id', 'user_type']);
            return redirect('/')->with('error', 'Doctor account not found.');
        }

        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();
        $nextWeek = Carbon::today()->addDays(7);

        /*
        |--------------------------------------------------------------------------
        | Dashboard Statistics
        |--------------------------------------------------------------------------
        */

        $total_appointments = DB::table('appointments')
            ->where('doctor_id', $doctorId)
            ->count();

        $today_appointments = DB::table('appointments')
            ->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $today)
            ->count();

        $total_patients = DB::table('appointments')
            ->where('doctor_id', $doctorId)
            ->distinct('patient_id')
            ->count('patient_id');

        $pending_appointments = DB::table('appointments')
            ->where('doctor_id', $doctorId)
            ->where('status', 'pending')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | Today's Appointments
        |--------------------------------------------------------------------------
        */

        $todaysAppointments = DB::table('appointments as a')
            ->leftJoin('patients as p', 'a.patient_id', '=', 'p.id')
            ->where('a.doctor_id', $doctorId)
            ->whereDate('a.appointment_date', $today)
            ->select(
                'a.*',
                'p.first_name as patient_first_name',
                'p.last_name as patient_last_name',
                'p.email as patient_email'
            )
            ->orderBy('a.appointment_time', 'asc')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Upcoming Appointments This Week
        |--------------------------------------------------------------------------
        */

        $upcomingWeekAppointments = DB::table('appointments as a')
            ->leftJoin('patients as p', 'a.patient_id', '=', 'p.id')
            ->where('a.doctor_id', $doctorId)
            ->whereBetween('a.appointment_date', [
                $tomorrow->toDateString(),
                $nextWeek->toDateString()
            ])
            ->select(
                'a.*',
                'p.first_name as patient_first_name',
                'p.last_name as patient_last_name',
                'p.email as patient_email'
            )
            ->orderBy('a.appointment_date', 'asc')
            ->orderBy('a.appointment_time', 'asc')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Today's Appointment Status Counts
        |--------------------------------------------------------------------------
        */

        $statusNames = [
            'pending',
            'confirmed',
            'completed',
            'cancelled',
            'no_show',
            'rescheduled',
            'reschedule_pending'
        ];

        $today_status_counts = [];

        foreach ($statusNames as $status) {
            $today_status_counts[$status] = DB::table('appointments')
                ->where('doctor_id', $doctorId)
                ->whereDate('appointment_date', $today)
                ->where('status', $status)
                ->count();
        }


        /*
        |--------------------------------------------------------------------------
        | Today's Hourly Appointment Data
        |--------------------------------------------------------------------------
        */

        $today_hourly_data = [];

        for ($hour = 0; $hour < 24; $hour++) {
            $hourStart = sprintf('%02d:00:00', $hour);
            $hourEnd = sprintf('%02d:59:59', $hour);

            $count = DB::table('appointments')
                ->where('doctor_id', $doctorId)
                ->whereDate('appointment_date', $today)
                ->whereBetween('appointment_time', [$hourStart, $hourEnd])
                ->count();

            $today_hourly_data[] = [
                'hour' => $hour,
                'label' => Carbon::createFromTime($hour)->format('g A'),
                'total' => $count
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Weekly Appointment Data - Last 7 Days
        |--------------------------------------------------------------------------
        */

        $weekly_data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $appointments = DB::table('appointments')
                ->where('doctor_id', $doctorId)
                ->whereDate('appointment_date', $date)
                ->get();

            $weekly_data[] = [
                'date' => $date->toDateString(),
                'label' => $date->format('D'),
                'total' => $appointments->count(),
                'confirmed' => $appointments->where('status', 'confirmed')->count(),
                'pending' => $appointments->where('status', 'pending')->count(),
                'completed' => $appointments->where('status', 'completed')->count(),
                'cancelled' => $appointments->where('status', 'cancelled')->count(),
                'no_show' => $appointments->where('status', 'no_show')->count()
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Monthly Appointment Data - Last 4 Weeks
        |--------------------------------------------------------------------------
        */

        $monthly_data = [];

        for ($i = 3; $i >= 0; $i--) {
            $weekStart = Carbon::today()
                ->subWeeks($i)
                ->startOfWeek();

            $weekEnd = Carbon::today()
                ->subWeeks($i)
                ->endOfWeek();

            $appointments = DB::table('appointments')
                ->where('doctor_id', $doctorId)
                ->whereBetween('appointment_date', [
                    $weekStart->toDateString(),
                    $weekEnd->toDateString()
                ])
                ->get();

            $monthly_data[] = [
                'label' => $weekStart->format('M j'),
                'start_date' => $weekStart->toDateString(),
                'end_date' => $weekEnd->toDateString(),
                'total' => $appointments->count(),
                'confirmed' => $appointments->where('status', 'confirmed')->count(),
                'pending' => $appointments->where('status', 'pending')->count(),
                'completed' => $appointments->where('status', 'completed')->count(),
                'cancelled' => $appointments->where('status', 'cancelled')->count(),
                'no_show' => $appointments->where('status', 'no_show')->count()
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Weekly Daily Trend Data
        |--------------------------------------------------------------------------
        */

        $trend_weekly_daily = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $appointments = DB::table('appointments')
                ->where('doctor_id', $doctorId)
                ->whereDate('appointment_date', $date)
                ->get();

            $trend_weekly_daily[] = [
                'date' => $date->toDateString(),
                'label' => $date->format('D'),
                'total' => $appointments->count(),
                'confirmed' => $appointments->where('status', 'confirmed')->count(),
                'pending' => $appointments->where('status', 'pending')->count(),
                'completed' => $appointments->where('status', 'completed')->count(),
                'cancelled' => $appointments->whereIn('status', [
                    'cancelled',
                    'no_show'
                ])->count()
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Monthly Weekly Trend Data
        |--------------------------------------------------------------------------
        */

        $trend_monthly_weekly = [];

        for ($i = 3; $i >= 0; $i--) {
            $weekStart = Carbon::today()
                ->subWeeks($i)
                ->startOfWeek();

            $weekEnd = Carbon::today()
                ->subWeeks($i)
                ->endOfWeek();

            $appointments = DB::table('appointments')
                ->where('doctor_id', $doctorId)
                ->whereBetween('appointment_date', [
                    $weekStart->toDateString(),
                    $weekEnd->toDateString()
                ])
                ->get();

            $trend_monthly_weekly[] = [
                'label' => $weekStart->format('M j'),
                'total' => $appointments->count(),
                'confirmed' => $appointments->where('status', 'confirmed')->count(),
                'pending' => $appointments->where('status', 'pending')->count(),
                'completed' => $appointments->where('status', 'completed')->count()
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Return Dashboard View
        |--------------------------------------------------------------------------
        */

        return view('doctor.dashboard-doctor', compact(
            'doctor',
            'total_appointments',
            'today_appointments',
            'total_patients',
            'pending_appointments',
            'weekly_data',
            'monthly_data',
            'today_hourly_data',
            'today_status_counts',
            'trend_weekly_daily',
            'trend_monthly_weekly',
            'todaysAppointments',
            'upcomingWeekAppointments',
            'unreadNotificationsCount'
        ));
    }
    /*
|--------------------------------------------------------------------------
| Doctor Notifications
|--------------------------------------------------------------------------
*/

public function notifications()
{
    // Check if logged in as a doctor
    if (!session()->has('user_id') || session('user_type') !== 'doctor') {
        return redirect('/')->with('error', 'Please login as a doctor.');
    }

    $doctorId = session('user_id');

    // Get all notifications for this doctor
    $notifications = DB::table('notifications')
        ->where('doctor_id', $doctorId)
        ->orderBy('created_at', 'desc')
        ->get();

    // Count unread notifications
    $unreadNotificationsCount = DB::table('notifications')
        ->where('doctor_id', $doctorId)
        ->where('is_read', 0)
        ->count();

    return view('doctor.notifications', compact(
        'notifications',
        'unreadNotificationsCount'
    ));
}

    /*
    |--------------------------------------------------------------------------
    | Doctor Logout
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        session()->forget(['user_id', 'user_type']);

        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out successfully.');
    }
}
