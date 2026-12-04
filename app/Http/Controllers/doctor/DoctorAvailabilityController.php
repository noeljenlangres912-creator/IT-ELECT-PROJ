<?php

namespace App\Http\Controllers\doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class DoctorAvailabilityController extends Controller
{
    private const DAYS = [
        'monday',
        'tuesday',
        'wednesday',
        'thursday',
        'friday',
        'saturday',
        'sunday',
    ];

    /**
     * Display the doctor's weekly availability.
     */
    public function index()
    {
        if (session('user_type') !== 'doctor' || !session()->has('user_id')) {
            return redirect('/')->with('error', 'Please login as a doctor');
        }

        try {
            $doctor = DB::table('doctors as d')
                ->leftJoin('doctor_categories as dc', 'd.category_id', '=', 'dc.id')
                ->select('d.*', 'dc.category_name')
                ->where('d.id', session('user_id'))
                ->first();

            if (!$doctor) {
                return redirect('/')->with('error', 'Doctor account not found.');
            }

            $availability = DB::table('doctor_availability')
                ->where('doctor_id', session('user_id'))
                ->orderByRaw("FIELD(day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')")
                ->get();

            $availabilityByDay = [];
            foreach ($availability as $slot) {
                $availabilityByDay[$slot->day_of_week] = $slot;
            }

            return view('doctor.availability', [
                'doctor' => $doctor,
                'availability_by_day' => $availabilityByDay,
            ]);
        } catch (Throwable $e) {
            report($e);
            return back()->with('error', 'Unable to load doctor availability.');
        }
    }

    /**
     * Save the doctor's weekly availability.
     */
    public function save(Request $request)
    {
        if (session('user_type') !== 'doctor' || !session()->has('user_id')) {
            return redirect('/')->with('error', 'Please login as a doctor');
        }

        if ($request->input('action') !== 'save_availability') {
            return redirect()->route('doctor.availability');
        }

        $doctorId = session('user_id');
        $hasPatientsPerDay = Schema::hasColumn('doctor_availability', 'patients_per_day');

        try {
            DB::transaction(function () use ($request, $doctorId, $hasPatientsPerDay) {
                DB::table('doctor_availability')
                    ->where('doctor_id', $doctorId)
                    ->delete();

                foreach (self::DAYS as $day) {
                    $isAvailable = $request->boolean($day . '_available');
                    $startTime = $request->input($day . '_start');
                    $endTime = $request->input($day . '_end');
                    $patientsPerDay = (int) $request->input($day . '_patients', 10);

                    if ($isAvailable && $startTime && $endTime) {
                        $record = [
                            'doctor_id' => $doctorId,
                            'day_of_week' => $day,
                            'start_time' => $startTime,
                            'end_time' => $endTime,
                            'is_available' => 1,
                        ];

                        if ($hasPatientsPerDay) {
                            $record['patients_per_day'] = $patientsPerDay;
                        }

                        DB::table('doctor_availability')->insert($record);
                    }
                }
            });

            return redirect()->route('doctor.availability')
                ->with('message', 'Availability updated successfully!');
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('doctor.availability')
                ->with('error', 'Error saving availability: ' . $e->getMessage());
        }
    }

    /**
     * Log out the doctor.
     */
    public function logout()
    {
        if (session('user_type') === 'doctor') {
            session()->invalidate();
            session()->regenerateToken();
        }

        return redirect('/');
    }
}
