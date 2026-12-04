<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MedicalRecordController extends Controller
{
    private function patientId()
    {
        if (!session('logged_in') || session('user_type') !== 'patient' || !session('user_id')) {
            return null;
        }

        return session('user_id');
    }

    public function index()
    {
        $patientId = $this->patientId();

        if (!$patientId) {
            return redirect()->route('custom.login.page');
        }

        $patient = DB::table('patients')->where('id', $patientId)->first();

        // Check optional document columns so older databases remain compatible.
        $hasMedicalRecordColumn = Schema::hasColumn('appointments', 'medical_record');
        $hasMedicalPrescriptionColumn = Schema::hasColumn('appointments', 'medical_prescription');

        // a.* includes clinical notes, diagnostics, treatment, and optional document fields.
        $appointments = DB::table('appointments as a')
            ->join('doctors as d', 'a.doctor_id', '=', 'd.id')
            ->join('doctor_categories as dc', 'd.category_id', '=', 'dc.id')
            ->where('a.patient_id', $patientId)
            ->where('a.status', 'completed')
            ->select(
                'a.*',
                'd.first_name as doctor_first_name',
                'd.last_name as doctor_last_name',
                'd.phone_number as doctor_phone',
                'd.profile_picture',
                'dc.category_name'
            )
            ->orderByDesc('a.appointment_date')
            ->orderByDesc('a.appointment_time')
            ->get();

        foreach ($appointments as $appointment) {
            $appointment->profile_picture_exists = !empty($appointment->profile_picture)
                && file_exists(public_path('uploads/profile_pictures/' . basename($appointment->profile_picture)));
            $appointment->profile_picture_url = $appointment->profile_picture_exists
                ? asset('uploads/profile_pictures/' . rawurlencode(basename($appointment->profile_picture)))
                : null;

            foreach (['medical_record', 'medical_prescription'] as $field) {
                $filename = $appointment->{$field} ?? null;
                $safeName = $filename ? basename($filename) : null;
                $exists = $safeName && file_exists(public_path('uploads/appointment_documents/' . $safeName));
                $extension = strtolower(pathinfo($safeName ?? '', PATHINFO_EXTENSION));

                $appointment->{$field . '_exists'} = (bool) $exists;
                $appointment->{$field . '_is_image'} = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'], true);
                $appointment->{$field . '_url'} = $exists
                    ? asset('uploads/appointment_documents/' . rawurlencode($safeName))
                    : null;
            }
        }

        return view('patients.medical-records', compact(
            'patient',
            'appointments',
            'hasMedicalRecordColumn',
            'hasMedicalPrescriptionColumn'
        ));
    }
}
