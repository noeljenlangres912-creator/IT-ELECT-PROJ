<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;

class AdminSignupController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9_]+$/',
                'unique:admins,username',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:admins,email',
            ],
            'role' => ['required', 'in:admin,moderator'],
            'password' => ['required', 'string', 'min:6'],
            'confirm_password' => ['required', 'same:password'],
        ], [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'username.required' => 'Username is required.',
            'username.regex' => 'Username can only contain letters, numbers, and underscores.',
            'username.unique' => 'Username already exists.',
            'email.required' => 'Email is required.',
            'email.email' => 'Invalid email format.',
            'email.unique' => 'Email already exists.',
            'role.required' => 'Role is required.',
            'password.min' => 'Password must be at least 6 characters long.',
            'confirm_password.same' => 'Passwords do not match.',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.admin-login')
                ->withErrors($validator)
                ->withInput($request->except([
                    'password',
                    'confirm_password',
                ]))
                ->with('show_signup', true);
        }

        try {
            DB::table('admins')->insert([
                'first_name' => trim($request->first_name),
                'last_name' => trim($request->last_name),
                'username' => trim($request->username),
                'email' => trim($request->email),
                'role' => $request->role,
                'password' => Hash::make($request->password),
            ]);

            return redirect()
                ->route('admin.admin-login')
                ->with('success', 'Admin account created successfully! Please login.');

        } catch (QueryException $e) {

            return redirect()
                ->route('admin.admin-login')
                ->withInput($request->except([
                    'password',
                    'confirm_password',
                ]))
                ->with('error', 'Registration failed. Please try again.')
                ->with('show_signup', true);
        }
    }
}
