<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AdminLogsController extends Controller
{
    public function index(Request $request)
    {
        // Check if admin is logged in
        if (!session('admin_logged_in') || !session('admin_id')) {
            return redirect()->route('admin.login')
                ->with('error', 'Please log in as admin first.');
        }

        // Get admin information
        $admin = DB::table('admins')
            ->where('id', session('admin_id'))
            ->first();

        // Check if admin account exists
        if (!$admin) {
            session()->forget([
                'admin_id',
                'admin_username',
                'admin_first_name',
                'admin_last_name',
                'admin_role',
                'admin_logged_in'
            ]);

            return redirect()->route('admin.login')
                ->with('error', 'Admin account not found. Please log in again.');
        }

        // Pagination settings
        $logs_per_page = 50;

        // Get total number of logs
        $total_logs = DB::table('admin_logs')->count();

        // Calculate total pages
        $total_pages = (int) ceil($total_logs / $logs_per_page);

        // Get logs with pagination
        $logs = DB::table('admin_logs')
            ->orderByDesc('created_at')
            ->paginate($logs_per_page)
            ->withQueryString();

        // Current page and offset
        $current_page = $logs->currentPage();
        $offset = ($current_page - 1) * $logs_per_page;

        return view('admin.admin-logs', compact(
            'admin',
            'logs',
            'logs_per_page',
            'total_logs',
            'total_pages',
            'current_page',
            'offset'
        ));
    }
}
