<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\VerificationService;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    protected $verificationService;

    public function __construct(VerificationService $verificationService)
    {
        $this->verificationService = $verificationService;
    }

    public function verify(Request $request)
    {
        // Validate OTP and email
        $request->validate([
            'verification_code' => 'required|string|size:6',
            'email' => 'required|email',
        ]);

        // Check pending login session
        $pendingLogin = $request->session()->get('pending_login');

        if (!$pendingLogin) {
            return redirect()
                ->route('custom.login.page')
                ->with('error', 'No pending login session found. Please login again.');
        }

        $email = trim($request->email);
        $code = trim($request->verification_code);

        // Ensure email matches pending login
        if (strtolower($email) !== strtolower($pendingLogin['email'])) {
            return redirect()
                ->route('custom.login.page', [
                    'verify' => 1,
                    'email' => $pendingLogin['email'],
                ])
                ->with('error', 'Email does not match the pending login.');
        }

        // Verify OTP
        $result = $this->verificationService->verifyCode(
            $email,
            $code,
            (int) $pendingLogin['user_id'],
            $pendingLogin['user_type']
        );

        if (!$result) {
            return redirect()
                ->route('custom.login.page', [
                    'verify' => 1,
                    'email' => $email,
                ])
                ->with('error', 'Invalid or expired verification code. Please try again.');
        }

        // Regenerate Laravel session ID
        $request->session()->regenerate();

        // Create logged-in session
        $request->session()->put([
            'user_id' => $pendingLogin['user_id'],
            'email' => $pendingLogin['email'],
            'first_name' => $pendingLogin['first_name'],
            'last_name' => $pendingLogin['last_name'],
            'user_type' => $pendingLogin['user_type'],
            'logged_in' => true,
            'username' => $pendingLogin['username'] ?? null,
        ]);

        // Clear pending login
        $request->session()->forget('pending_login');

        // Dashboard redirect
        if ($pendingLogin['user_type'] === 'doctor') {
            return redirect()->route('doctor.dashboard-doctor');
        }

        return redirect()->route('patients.dashboard-patient');
    }

    public function resend(Request $request)
    {
        $pendingLogin = $request->session()->get('pending_login');

        if (!$pendingLogin) {
            return response()->json([
                'success' => false,
                'message' => 'Login session expired. Please login again.',
            ], 401);
        }

        $email = $pendingLogin['email'];

        $userName = $pendingLogin['first_name'] . ' ' .
                    $pendingLogin['last_name'];

        $verificationCode = $this->verificationService
            ->generateVerificationCode();

        $stored = $this->verificationService->storeVerificationCode(
            $email,
            $pendingLogin['user_type'],
            $verificationCode,
            (int) $pendingLogin['user_id']
        );

        if (!$stored) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate a new code. Please try again.',
            ], 500);
        }

        $sent = $this->verificationService->sendVerificationEmail(
            $email,
            $userName,
            $verificationCode
        );

        if (!$sent) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send email. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'A new verification code has been sent to your email.',
        ]);
    }
}
