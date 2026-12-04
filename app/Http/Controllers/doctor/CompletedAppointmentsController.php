<?php

namespace App\Http\Controllers\doctor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CompletedAppointmentsController extends Controller
{
    public function index()
    {
        // Keep the same session-based doctor login check as the original PHP page.
        if (!session()->has('user_id') || session('user_type') !== 'doctor') {
            return redirect('/login');
        }

        $doctorId = session('user_id');

        $doctor = DB::table('doctors')
            ->where('id', $doctorId)
            ->first();

        // The original page supports databases where these columns may not exist.
        $hasMedicalRecord = Schema::hasColumn('appointments', 'medical_record');
        $hasMedicalPrescription = Schema::hasColumn('appointments', 'medical_prescription');

        $columns = [
            'a.*',
            'p.first_name as patient_first_name',
            'p.last_name as patient_last_name',
            'p.middle_name as patient_middle_name',
            'p.email as patient_email',
            'p.birthdate as patient_birthdate',
            'p.gender as patient_gender',
            'p.profile_picture as patient_profile_picture',
        ];

        if ($hasMedicalRecord) {
            $columns[] = 'a.medical_record';
        }

        if ($hasMedicalPrescription) {
            $columns[] = 'a.medical_prescription';
        }

        $appointments = DB::table('appointments as a')
            ->join('patients as p', 'a.patient_id', '=', 'p.id')
            ->where('a.doctor_id', $doctorId)
            ->where('a.status', 'completed')
            ->orderByDesc('a.appointment_date')
            ->orderByDesc('a.created_at')
            ->select($columns)
            ->get();

        return view('doctor.completed-appointments', compact(
            'doctor',
            'appointments',
            'hasMedicalRecord',
            'hasMedicalPrescription'
        ));
    }
}
