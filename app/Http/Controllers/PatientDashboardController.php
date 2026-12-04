<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PatientDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Check custom patient login session
        if (
            !session('logged_in') ||
            session('user_type') !== 'patient' ||
            !session('user_id')
        ) {
            return redirect()
                ->route('custom.login.page')
                ->with('error', 'Please login first.');
        }

        $patientId = session('user_id');

        // Get patient information
        $patient = DB::table('patients')
            ->where('id', $patientId)
            ->first();

        if (!$patient) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('custom.login.page')
                ->with('error', 'Patient account not found.');
        }

        // Get latest profile picture
        $profilePicture = null;

       $profileMatches = glob(
    public_path("uploads/profile_pictures/profile_{$patientId}_*.{jpg,jpeg,png,gif}"),
    GLOB_BRACE
);
        if (!empty($profileMatches)) {
            usort(
                $profileMatches,
                fn ($a, $b) => filemtime($b) <=> filemtime($a)
            );

            $profilePicture = 'uploads/profile_pictures/' .
                basename($profileMatches[0]);
        }

        // Generate initials
        $name = trim(
            ($patient->first_name ?? '') . ' ' .
            ($patient->last_name ?? '')
        );

        if ($name === '') {
            $name = $patient->email ?? '';
        }

        $initials = '';

        foreach (preg_split('/\s+/', $name) as $part) {
            if ($part !== '') {
                $initials .= strtoupper(substr($part, 0, 1));
            }

            if (strlen($initials) >= 2) {
                break;
            }
        }

        // Today's date
        $today = Carbon::today()->toDateString();

        // Get today's and upcoming appointments
        $appointments = DB::table('appointments as a')
            ->join('doctors as d', 'a.doctor_id', '=', 'd.id')
            ->join('doctor_categories as dc', 'd.category_id', '=', 'dc.id')
            ->where('a.patient_id', $patientId)
            ->whereDate('a.appointment_date', '>=', $today)
            ->whereIn('a.status', ['pending', 'confirmed'])
            ->orderBy('a.appointment_date')
            ->orderBy('a.appointment_time')
            ->select(
                'a.*',
                'd.first_name as doctor_first_name',
                'd.last_name as doctor_last_name',
                'd.phone_number as doctor_phone',
                'dc.category_name',
                'd.profile_picture as doctor_profile_picture'
            )
            ->get();

        // Separate today's appointments
        $todayAppointments = $appointments
            ->filter(fn ($appointment) =>
                Carbon::parse($appointment->appointment_date)->toDateString() === $today
            )
            ->values();

        // Separate upcoming appointments
        $upcomingAppointments = $appointments
            ->filter(fn ($appointment) =>
                Carbon::parse($appointment->appointment_date)->toDateString() > $today
            )
            ->values();

        // Count active doctors
        $doctorCount = DB::table('doctors')
    ->where('doctors.is_active', 1)
    ->count();

        // Count completed appointments
        $completedCount = DB::table('appointments')
            ->where('patient_id', $patientId)
            ->where('status', 'completed')
            ->count();

        // Load patient dashboard
        return view('patients.dashboard-patient', compact(
            'patient',
            'profilePicture',
            'initials',
            'todayAppointments',
            'upcomingAppointments',
            'doctorCount',
            'completedCount'
        ));
    }
}
