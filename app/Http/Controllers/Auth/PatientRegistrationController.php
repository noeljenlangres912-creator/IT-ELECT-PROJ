<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class PatientRegistrationController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'birthdate' => 'required|date',
            'email' => 'required|email|max:255',
            'gender' => 'required|in:Male,Female,Other',
            'password' => 'required|string|min:6',
            'confirm_password' => 'required|same:password',
        ]);

        if (DB::table('patients')->where('email', $validated['email'])->exists()) {
            return back()
                ->withErrors(['email' => 'Email already exists.'])
                ->withInput($request->except('password', 'confirm_password'))
                ->with('show_signup', true);
        }

        try {
            DB::table('patients')->insert([
                'last_name' => $validated['last_name'],
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'birthdate' => $validated['birthdate'],
                'email' => $validated['email'],
                'gender' => $validated['gender'],
                'password' => Hash::make($validated['password']),
            ]);

            return redirect()
                ->route('custom.login.page')
                ->with('success', 'Registration successful! Please login.');

        } catch (\Exception $e) {
            Log::error('Patient registration failed: ' . $e->getMessage());

            return back()
                ->with('error', 'Registration failed. Please try again.')
                ->withInput($request->except('password', 'confirm_password'))
                ->with('show_signup', true);
        }
    }
}
