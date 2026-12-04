<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\Controller;

class AdminMedicalRecordsController extends Controller
{
    public function index()
    {
        // Keep compatibility with the session-based admin login in the original PHP page.
        if (session('admin_logged_in') !== true) {
            return redirect('/admin-login');
        }

        $admin = DB::table('admins')->where('id', session('admin_id'))->first();

        $hasMedicalRecord = Schema::hasColumn('appointments', 'medical_record');
        $hasMedicalPrescription = Schema::hasColumn('appointments', 'medical_prescription');

        $appointments = collect();

        if ($hasMedicalRecord || $hasMedicalPrescription) {
            $query = DB::table('appointments as a')
                ->join('patients as p', 'a.patient_id', '=', 'p.id')
                ->join('doctors as d', 'a.doctor_id', '=', 'd.id')
                ->leftJoin('doctor_categories as dc', 'd.category_id', '=', 'dc.id')
                ->where('a.status', 'completed')
                ->select([
                    'a.id',
                    'a.appointment_date',
                    'a.appointment_time',
                    'a.reason',
                    'a.symptoms',
                    'a.notes',
                    'p.first_name as patient_first_name',
                    'p.last_name as patient_last_name',
                    'p.email as patient_email',
                    'd.first_name as doctor_first_name',
                    'd.last_name as doctor_last_name',
                    'dc.category_name as doctor_category',
                ]);

            // The original template references these fields when present.
            foreach (['diagnostics', 'treatment'] as $optionalColumn) {
                if (Schema::hasColumn('appointments', $optionalColumn)) {
                    $query->addSelect('a.' . $optionalColumn);
                }
            }

            if ($hasMedicalRecord) {
                $query->addSelect('a.medical_record');
            }
            if ($hasMedicalPrescription) {
                $query->addSelect('a.medical_prescription');
            }

            $query->where(function ($where) use ($hasMedicalRecord, $hasMedicalPrescription) {
                if ($hasMedicalRecord) {
                    $where->whereNotNull('a.medical_record')->where('a.medical_record', '!=', '');
                }
                if ($hasMedicalPrescription) {
                    $method = $hasMedicalRecord ? 'orWhere' : 'where';
                    $where->{$method}(function ($sub) {
                        $sub->whereNotNull('a.medical_prescription')
                            ->where('a.medical_prescription', '!=', '');
                    });
                }
            });

            $appointments = $query
                ->orderByDesc('a.appointment_date')
                ->orderByDesc('a.appointment_time')
                ->get();
        }

        return view('admin.admin-medical-records', compact(
            'admin',
            'appointments',
            'hasMedicalRecord',
            'hasMedicalPrescription'
        ));
    }
}
