<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class AdminDoctorsController extends Controller
{
    private function ensureAdmin()
    {
        if (session('admin_logged_in') !== true) {
            return redirect()->route('admin.admin-login');
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $admin = DB::table('admins')->where('id', session('admin_id'))->first();

        $doctors = DB::table('doctors as d')
            ->leftJoin('doctor_categories as dc', 'd.category_id', '=', 'dc.id')
            ->select('d.*', 'dc.category_name')
            ->orderBy('d.last_name')
            ->orderBy('d.first_name')
            ->get();

        $categories = DB::table('doctor_categories')
            ->where('is_active', 1)
            ->orderBy('category_name')
            ->get();

        return view('admin.manage-doctors', compact('admin', 'doctors', 'categories'));
    }

    public function store(Request $request)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:doctors,username'],
            'email' => ['required', 'email', 'max:255', 'unique:doctors,email'],
            'password' => ['required', 'string', 'min:6'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:doctor_categories,id'],
            'license_number' => ['required', 'string', 'max:255', 'unique:doctors,license_number'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'bio' => ['nullable', 'string'],
        ], [
            'required' => 'All required fields must be filled',
            'password.min' => 'Password must be at least 6 characters long',
        ]);

        try {
            DB::table('doctors')->insert([
                'username' => trim($validated['username']),
                'email' => trim($validated['email']),
                'password' => Hash::make($validated['password']),
                'first_name' => trim($validated['first_name']),
                'last_name' => trim($validated['last_name']),
                'middle_name' => $validated['middle_name'] ?? null,
                'category_id' => $validated['category_id'],
                'license_number' => trim($validated['license_number']),
                'phone_number' => $validated['phone_number'] ?? null,
                'address' => $validated['address'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (QueryException $e) {
            return back()->withInput($request->except('password'))
                ->with('error', 'Could not create doctor. Check that username, email, and license number are unique.');
        }

        return back()->with('success', 'Doctor account created successfully!');
    }

    public function update(Request $request)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $id = $request->input('id');

        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:doctors,id'],
            'username' => ['required', 'string', 'max:255', Rule::unique('doctors', 'username')->ignore($id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('doctors', 'email')->ignore($id)],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:doctor_categories,id'],
            'license_number' => ['required', 'string', 'max:255', Rule::unique('doctors', 'license_number')->ignore($id)],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'bio' => ['nullable', 'string'],
        ]);

        try {
            DB::table('doctors')->where('id', $id)->update([
                'username' => trim($validated['username']),
                'email' => trim($validated['email']),
                'first_name' => trim($validated['first_name']),
                'last_name' => trim($validated['last_name']),
                'middle_name' => $validated['middle_name'] ?? null,
                'category_id' => $validated['category_id'],
                'license_number' => trim($validated['license_number']),
                'phone_number' => $validated['phone_number'] ?? null,
                'address' => $validated['address'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'updated_at' => now(),
            ]);
        } catch (QueryException $e) {
            return back()->withInput()->with('error', 'Could not update doctor. Check that username, email, and license number are unique.');
        }

        return back()->with('success', 'Doctor account updated successfully!');
    }

    public function destroy($id)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        DB::table('doctors')->where('id', $id)->delete();

        return back()->with('success', 'Doctor account deleted successfully!');
    }

    public function doctorAppointmentDetails()
{
    if ($redirect = $this->ensureAdmin()) {
        return $redirect;
    }

    $admin = DB::table('admins')
        ->where('id', session('admin_id'))
        ->first();

    $appointments = DB::table('appointments as a')
        ->join('doctors as d', 'a.doctor_id', '=', 'd.id')
        ->leftJoin('patients as p', 'a.patient_id', '=', 'p.id')
        ->select(
            'a.*',
            'd.first_name as doctor_first_name',
            'd.last_name as doctor_last_name',
            'p.first_name as patient_first_name',
            'p.last_name as patient_last_name'
        )
        ->orderByDesc('a.created_at')
        ->get();

    return view('admin.doctor-appointment-details', compact(
        'admin',
        'appointments'
    ));
}

    public function toggleStatus($id)
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $doctor = DB::table('doctors')->where('id', $id)->first();

        if (!$doctor) {
            return back()->with('error', 'Doctor account not found.');
        }

        DB::table('doctors')->where('id', $id)->update([
            'is_active' => $doctor->is_active ? 0 : 1,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Doctor status updated successfully!');
    }
}
