<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Check custom admin session
        if (!session('admin_logged_in') || !session('admin_id')) {
            return redirect()->route('admin.admin-login');
        }

        $admin = DB::table('admins')
            ->where('id', session('admin_id'))
            ->first();

        if (!$admin) {
            session()->invalidate();
            session()->regenerateToken();

            return redirect()->route('admin.admin-login');
        }

        // Dashboard statistics
        try {
            $patient_count = DB::table('patients')->count();
            $doctor_count = DB::table('doctors')->count();

            $active_doctors = DB::table('doctors')
                ->where('is_active', 1)
                ->count();

            $category_count = DB::table('doctor_categories')->count();

        } catch (\Exception $e) {
            $patient_count = 0;
            $doctor_count = 0;
            $active_doctors = 0;
            $category_count = 0;
        }

        return view('admin.dashboard-admin', compact(
            'admin',
            'patient_count',
            'doctor_count',
            'active_doctors',
            'category_count'
        ));
    }

    public function logout()
    {
        session()->forget([
            'admin_id',
            'admin_username',
            'admin_first_name',
            'admin_last_name',
            'admin_role',
            'admin_logged_in',
        ]);

        session()->regenerateToken();

        return redirect()
            ->route('admin.admin-login')
            ->with('success', 'You have been successfully logged out.');
    }
}
