<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminLoginController extends Controller
{
    /**
     * Display admin login page.
     */
    public function create()
    {
        return view('admin.admin-login');
    }

    /**
     * Process admin login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username is required.',
            'password.required' => 'Password is required.',
        ]);

        $username = trim($request->username);
        $password = $request->password;

        // Find admin by username
        $admin = DB::table('admins')
            ->where('username', $username)
            ->first();

        // Admin not found or incorrect password
        if (!$admin || !Hash::check($password, $admin->password)) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Invalid username or password');
        }

        // Check if admin account is active
        if (!(bool) $admin->is_active) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Account is deactivated. Please contact super admin.');
        }

        // Regenerate session after successful login
        $request->session()->regenerate();

        // Store admin information in session
        session([
            'admin_id' => $admin->id,
            'admin_username' => $admin->username,
            'admin_first_name' => $admin->first_name,
            'admin_last_name' => $admin->last_name,
            'admin_role' => $admin->role,
            'admin_logged_in' => true,
        ]);

        // Update last login
        DB::table('admins')
            ->where('id', $admin->id)
            ->update([
                'last_login' => now(),
            ]);

        // Log successful login
        Log::info('Admin successful login', [
            'admin_id' => $admin->id,
            'username' => $admin->username,
            'action' => 'login',
            'page' => 'admin-login.php',
        ]);

        // Redirect to admin dashboard
        return redirect()->route('admin.dashboard-admin');
    }
}
