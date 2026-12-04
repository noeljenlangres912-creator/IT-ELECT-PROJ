<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminPatientAppointmentsController extends Controller

{
    public function index(Request $request)
    {
        $search = $request->input('search', '');

        // Initialize empty collections
        $patients = collect();
        $appointmentsByPatient = collect();

        return view('admin.admin-patient-appointments', compact(
            'search',
            'patients',
            'appointmentsByPatient'
        ));
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name'       => ['required', 'string', 'max:255'],
            'last_name'        => ['required', 'string', 'max:255'],
            'username'         => ['required', 'string', 'regex:/^[a-zA-Z0-9_]+$/', 'unique:admins,username', 'max:255'],
            'email'            => ['required', 'email', 'unique:admins,email', 'max:255'],
            'role'             => ['required', 'string', 'max:255'],
            'password'         => ['required', 'string', 'min:6', 'same:confirm_password'],
            'confirm_password' => ['required', 'string'],
        ], [
            'first_name.required' => 'First name is required',
            'last_name.required'  => 'Last name is required',
            'username.required'   => 'Username is required',
            'username.regex'      => 'Username can only contain letters, numbers, and underscores',
            'username.unique'     => 'Username already exists',
            'email.required'      => 'Email is required',
            'email.email'         => 'Invalid email format',
            'email.unique'        => 'Email already exists',
            'role.required'       => 'Role is required',
            'password.min'        => 'Password must be at least 6 characters long',
            'password.same'       => 'Passwords do not match',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except(['password', 'confirm_password']));
        }

        try {
            DB::table('admins')->insert([
                'first_name' => trim($request->input('first_name')),
                'last_name'  => trim($request->input('last_name')),
                'username'   => trim($request->input('username')),
                'email'      => trim($request->input('email')),
                'role'       => $request->input('role'),
                'password'   => Hash::make($request->input('password')),
            ]);

            return redirect()->back()
                ->with('success', 'Admin account created successfully! Please login.');
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()->back()
                ->with('error', 'Registration failed. Please try again.')
                ->withInput($request->except(['password', 'confirm_password']));
        }
    }
   
}
