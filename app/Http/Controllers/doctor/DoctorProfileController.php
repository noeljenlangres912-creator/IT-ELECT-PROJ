<?php
namespace App\Http\Controllers\doctor;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;

class DoctorProfileController extends Controller
{
    private function getDoctor($doctorId)
    {
        return DB::table('doctors as d')
            ->leftJoin('doctor_categories as dc', 'd.category_id', '=', 'dc.id')
            ->select('d.*', 'dc.category_name')
            ->where('d.id', $doctorId)
            ->first();
    }

    public function show(Request $request)
    {
        if (!$request->session()->has('user_id') ||
            $request->session()->get('user_type') !== 'doctor') {
            return redirect()->route('login');
        }

        $doctor = $this->getDoctor($request->session()->get('user_id'));

        if (!$doctor) {
            abort(404, 'Doctor profile not found.');
        }

        return view('doctor.doctor-profile', compact('doctor'));
    }

    public function upload(Request $request)
    {
        if (!$request->session()->has('user_id') ||
            $request->session()->get('user_type') !== 'doctor') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Please log in again.'
            ], 401);
        }

        $request->validate([
            'profile_picture' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        ]);

        $doctorId = $request->session()->get('user_id');
        $doctor = DB::table('doctors')->where('id', $doctorId)->first();

        if (!$doctor) {
            return response()->json([
                'success' => false,
                'message' => 'Doctor profile not found.'
            ], 404);
        }

        $file = $request->file('profile_picture');
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = 'doctor_profile_' . $doctorId . '.' . $extension;

        // Keep the same filename pattern and public profile_pictures location.
        Storage::disk('public')->putFileAs('profile_pictures', $file, $filename);

        DB::table('doctors')
            ->where('id', $doctorId)
            ->update(['profile_picture' => $filename]);

        return response()->json([
            'success' => true,
            'message' => 'Profile picture updated successfully!',
            'preview_url' => asset('storage/profile_pictures/' . $filename),
        ]);
    }
    public function logout(Request $request)
{
    // Clear the doctor's session
    $request->session()->invalidate();

    // Regenerate CSRF token
    $request->session()->regenerateToken();

    // Return to login form
    return redirect()->route('login')
        ->with('success', 'You have successfully logged out.');
}

}
