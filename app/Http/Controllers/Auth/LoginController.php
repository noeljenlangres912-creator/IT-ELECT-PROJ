<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\VerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    protected $verificationService;

    public function __construct(VerificationService $verificationService)
    {
        $this->verificationService = $verificationService;
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'user_type' => 'nullable|in:patient,doctor',
        ]);

        $email = trim($request->email);
        $password = $request->password;
        $userType = $request->input('user_type', 'patient');

        // Check doctor account
        if ($userType === 'doctor') {
            $user = DB::table('doctors')
                ->where('email', $email)
                ->first();

            if (!$user || !Hash::check($password, $user->password)) {
                return back()
                    ->with('error', 'Invalid email or password')
                    ->withInput($request->only('email', 'user_type'));
            }

            if (!$user->is_active) {
                return back()->with(
                    'error',
                    'Your account has been deactivated. Please contact administrator.'
                );
            }

        } else {
            // Check patient account
            $user = DB::table('patients')
                ->where('email', $email)
                ->first();

            if (!$user || !Hash::check($password, $user->password)) {
                return back()
                    ->with('error', 'Invalid email or password')
                    ->withInput($request->only('email', 'user_type'));
            }
        }

        $userName = $user->first_name . ' ' . $user->last_name;

        // Generate verification code
        $verificationCode = $this->verificationService
            ->generateVerificationCode();

        // Store verification code
        $stored = $this->verificationService->storeVerificationCode(
            $email,
            $userType,
            $verificationCode,
            $user->id
        );

        if (!$stored) {
            return back()->with(
                'error',
                'Failed to generate verification code. Please try again.'
            );
        }

        // Send verification email
        $sent = $this->verificationService->sendVerificationEmail(
            $email,
            $userName,
            $verificationCode
        );

        if (!$sent) {
            return back()->with(
                'error',
                'Failed to send verification email. Please try again.'
            );
        }

        // Regenerate session ID
        $request->session()->regenerate();

        // Store pending login information ONCE
        $request->session()->put('pending_login', [
            'user_id' => $user->id,
            'email' => $email,
            'user_type' => $userType,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'username' => $user->username ?? null,
        ]);

        // Redirect to OTP verification
        return redirect()->route('custom.login.page', [
            'verify' => 1,
            'email' => $email,
        ]);
    }
}
