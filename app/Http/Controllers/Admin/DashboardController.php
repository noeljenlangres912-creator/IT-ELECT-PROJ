<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Check if admin is logged in
        if (
            !session()->has('admin_id') ||
            session('admin_logged_in') !== true
        ) {
            return redirect()->route('login');
        }

        // Get admin information
        $admin = DB::table('admins')
            ->where('id', session('admin_id'))
            ->first();

        // Check if admin account exists and is active
        if (!$admin || !$admin->is_active) {
            session()->forget([
                'admin_id',
                'admin_username',
                'admin_first_name',
                'admin_last_name',
                'admin_role',
                'admin_logged_in'
            ]);

            return redirect()->route('login');
        }

        // Get dashboard statistics
        $patient_count = DB::table('patients')->count();

        $doctor_count = DB::table('doctors')->count();

        $active_doctors = DB::table('doctors')
            ->where('is_active', 1)
            ->count();

        $category_count = DB::table('doctor_categories')->count();

        // Display admin dashboard
        return view('admin.dashboard-admin', compact(
            'admin',
            'patient_count',
            'doctor_count',
            'active_doctors',
            'category_count'
        ));
    }
}
