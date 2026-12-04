<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorAvailability;
use App\Models\DoctorCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PatientAppointmentController extends Controller
{
    /**
     * Return the patient ID from the custom OTP login session.
     */
    private function authenticatedPatientId()
    {
        if (
            !session('logged_in') ||
            session('user_type') !== 'patient' ||
            !session('user_id')
        ) {
            return null;
        }

        return (int) session('user_id');
    }

    /**
     * Redirect unauthenticated patients to login.
     */
    private function loginRedirect()
    {
        return redirect()
            ->route('custom.login.page')
            ->with('error', 'Please login as a patient to book an appointment.');
    }

    /**
     * Display the appointment booking page.
     */
    public function create(Request $request)
    {
        $patientId = $this->authenticatedPatientId();

        if (!$patientId) {
            return $this->loginRedirect();
        }

        $patient = DB::table('patients')
            ->where('id', $patientId)
            ->first();

        if (!$patient) {
            $request->session()->forget([
                'user_id',
                'user_type',
                'logged_in',
                'email',
                'first_name',
                'last_name'
            ]);

            return $this->loginRedirect();
        }

        $categories = DoctorCategory::where('is_active', 1)
            ->orderBy('category_name')
            ->get();

        $doctors = Doctor::with('category')
            ->join(
                'doctor_categories',
                'doctors.category_id',
                '=',
                'doctor_categories.id'
            )
            ->where('doctors.is_active', 1)
            ->where('doctor_categories.is_active', 1)
            ->orderBy('doctor_categories.category_name')
            ->orderBy('doctors.first_name')
            ->orderBy('doctors.last_name')
            ->select(
                'doctors.*',
                'doctor_categories.category_name'
            )
            ->get();

        $doctorAvailabilityData = [];

        foreach ($doctors as $doctor) {
            $doctorAvailabilityData[$doctor->id] =
                $this->getDoctorAvailabilityHelper($doctor->id);
        }

        return view('patients.book-appointment', [
            'patient' => $patient,
            'patient_id' => $patientId,
            'categories' => $categories,
            'doctors' => $doctors,
            'doctorAvailabilityData' => $doctorAvailabilityData,
            'message' => session('success', ''),
            'error' => session('error', ''),
        ]);
    }

    /**
     * Store a new appointment.
     */
   
/**
 * Store a new appointment.
 */
public function store(Request $request)
{
    $patientId = $this->authenticatedPatientId();

    if (!$patientId) {
        return $this->loginRedirect();
    }

    $validated = $request->validate([
        'doctor_id' => [
            'required',
            'integer',
            'exists:doctors,id'
        ],
        'appointment_date' => [
            'required',
            'date',
            'after_or_equal:today'
        ],
        'appointment_time' => [
            'required',
            'date_format:H:i'
        ],
        'appointment_type' => [
            'required',
            'in:consultation,follow_up,emergency,routine_checkup,specialist_visit'
        ],
        'reason' => [
            'nullable',
            'string',
            'max:1000'
        ],
        'symptoms' => [
            'nullable',
            'string',
            'max:2000'
        ],
    ]);

    $patient = DB::table('patients')
        ->where('id', $patientId)
        ->first();

    if (!$patient) {
        return $this->loginRedirect();
    }

    $doctorId = (int) $validated['doctor_id'];
    $date = $validated['appointment_date'];
    $appointmentTime = $validated['appointment_time'] . ':00';

    $day = strtolower(date('l', strtotime($date)));

    try {
        $appointment = DB::transaction(function () use (
            $patientId,
            $doctorId,
            $date,
            $appointmentTime,
            $day,
            $validated
        ) {

            // Lock the doctor's availability row.
            // This helps prevent two patients from booking simultaneously.
            $availability = DoctorAvailability::where('doctor_id', $doctorId)
                ->where('day_of_week', $day)
                ->where('is_available', 1)
                ->lockForUpdate()
                ->first();

            if (!$availability) {
                throw new \RuntimeException('NOT_AVAILABLE');
            }

            // Generate the doctor's appointment times.
            $availableTimes = $this->generateAppointmentTimes($availability);

            // Make sure the submitted time is a valid appointment slot.
            if (!in_array($appointmentTime, $availableTimes, true)) {
                throw new \RuntimeException('INVALID_TIME');
            }

            // Check whether another patient already booked this exact time.
            
// Check existing appointments and enforce the 40-minute interval.
$existingTimes = Appointment::where('doctor_id', $doctorId)
    ->whereDate('appointment_date', $date)
    ->whereIn('status', ['pending', 'confirmed', 'reschedule_pending'])
    ->pluck('appointment_time');

$requestedTimestamp = strtotime($appointmentTime);

foreach ($existingTimes as $existingTime) {

    $existingTimestamp = strtotime($existingTime);

    // Do not allow another appointment within 40 minutes.
    if (abs($requestedTimestamp - $existingTimestamp) < (40 * 60)) {
        throw new \RuntimeException('SLOT_TAKEN');
    }
}


            // Count all active appointments for this doctor and date.
            $bookedCount = Appointment::where('doctor_id', $doctorId)
                ->whereDate('appointment_date', $date)
    ->whereIn('status', ['pending', 'confirmed', 'reschedule_pending'])
    ->count();

            $dailyLimit = isset($availability->patients_per_day)
                && (int) $availability->patients_per_day > 0
                    ? (int) $availability->patients_per_day
                    : 10;

            if ($bookedCount >= $dailyLimit) {
                throw new \RuntimeException('FULL');
            }

            // Save the appointment using the patient's selected time.
            return Appointment::create([
                'patient_id' => $patientId,
                'doctor_id' => $doctorId,
                'appointment_date' => $date,
                'appointment_time' => $appointmentTime,
                'appointment_type' => $validated['appointment_type'],
                'reason' => $validated['reason'] ?? null,
                'symptoms' => $validated['symptoms'] ?? null,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('patient.book-appointment')
            ->with(
                'success',
                'Appointment booked successfully. Your request is pending confirmation.'
            );

    } catch (\RuntimeException $e) {

        $messages = [
            'NOT_AVAILABLE' => 'The selected doctor is not available on this date.',
            'INVALID_TIME' => 'The selected appointment time is invalid. Please select another time.',
            'SLOT_TAKEN' => 'Sorry, another patient has already booked this time. Please select another available time.',
            'FULL' => 'All appointment slots for this date are full. Please select another date.',
        ];

        if (isset($messages[$e->getMessage()])) {
            return back()
                ->withInput()
                ->with('error', $messages[$e->getMessage()]);
        }

        Log::error('Appointment booking failed: ' . $e->getMessage());

        return back()
            ->withInput()
            ->with('error', 'Unable to book the appointment. Please try again.');

    } catch (\Throwable $e) {

        Log::error('Appointment booking failed: ' . $e->getMessage());

        return back()
            ->withInput()
            ->with('error', 'Unable to book the appointment. Please try again.');
    }
}


    /**
     * API: Get available appointment slots.
     */
    public function getAvailableSlotsApi(Request $request)
    {
        if (!$this->authenticatedPatientId()) {
            return response()->json([
                'message' => 'Unauthenticated'
            ], 401);
        }

        $request->validate([
            'doctor_id' => [
                'required',
                'integer',
                'exists:doctors,id'
            ],
            'date' => [
                'required',
                'date',
                'after_or_equal:today'
            ],
        ]);

        return response()->json(
            $this->getAvailableSlotsData(
                (int) $request->query('doctor_id'),
                $request->query('date')
            )
        );
    }

    /**
     * Get available slot information.
     */
   
/**
 * Get available appointment slots.
 */
private function getAvailableSlotsData($doctorId, $date)
{
    $day = strtolower(date('l', strtotime($date)));

    $availability = DoctorAvailability::where('doctor_id', $doctorId)
        ->where('day_of_week', $day)
        ->where('is_available', 1)
        ->first();

    if (!$availability) {
        return [
            'available' => false,
            'slots_left' => 0,
            'total_slots' => 0,
            'booked' => 0,
            'slots' => [],
        ];
    }

    // Generate the doctor's appointment times.
    $appointmentTimes = $this->generateAppointmentTimes($availability);

    // Get already-booked appointment times.
    $bookedTimes = Appointment::where('doctor_id', $doctorId)
         ->whereDate('appointment_date', $date)
    ->whereIn('status', ['pending', 'confirmed', 'reschedule_pending'])
    ->pluck('appointment_time')
    ->map(function ($time) {
        return substr((string) $time, 0, 8);
    })
    ->toArray();

    $slots = [];

    foreach ($appointmentTimes as $time) {

        $isBooked = in_array($time, $bookedTimes, true);

        $slots[] = [
            'value' => substr($time, 0, 5),
            'label' => date('g:i A', strtotime($time)),
            'booked' => $isBooked,
        ];
    }

    $total = count($slots);

    $booked = count(array_filter($slots, function ($slot) {
        return $slot['booked'];
    }));

    return [
        'available' => $total > 0,
        'slots_left' => $total - $booked,
        'total_slots' => $total,
        'booked' => $booked,
        'slots' => $slots,
    ];
}


/**
 * Get the doctor's weekly availability.
 */
public function getDoctorAvailabilityHelper($doctorId)
{
    $records = DoctorAvailability::where('doctor_id', $doctorId)
        ->get();

    $days = [
        'monday',
        'tuesday',
        'wednesday',
        'thursday',
        'friday',
        'saturday',
        'sunday'
    ];

    $result = [];

    foreach ($days as $day) {
        $record = $records->firstWhere('day_of_week', $day);

        $result[$day] = [
            'day_of_week' => $day,
            'start_time' => $record->start_time ?? '09:00:00',
            'end_time' => $record->end_time ?? '17:00:00',
            'is_available' => (int) ($record->is_available ?? 0),
            'patients_per_day' => (int) ($record->patients_per_day ?? 10),
        ];
    }

    return $result;
}

/**
 * Generate appointment times using 30-minute intervals.
 */

/**
 * Generate appointment times:
 * 30 minutes consultation + 10 minutes rest.
 */
/**
 * Generate appointment times.
 *
 * Consultation: 30 minutes
 * Rest between patients: 10 minutes
 * Lunch break: 12:00 PM - 1:00 PM
 */
private function generateAppointmentTimes($availability)
{
    $startTime = strtotime(
        $availability->start_time ?: '09:00:00'
    );

    $endTime = strtotime(
        $availability->end_time ?: '17:00:00'
    );

    $consultationDuration = 30 * 60;
    $restDuration = 10 * 60;
    $interval = $consultationDuration + $restDuration;

    $lunchStart = strtotime('12:00:00');
    $lunchEnd = strtotime('13:00:00');

    $times = [];

    for (
        $time = $startTime;
        $time + $consultationDuration <= $endTime;
        $time += $interval
    ) {
        $appointmentEnd = $time + $consultationDuration;

        // Skip appointments that overlap the lunch break.
        $overlapsLunch =
            $time < $lunchEnd &&
            $appointmentEnd > $lunchStart;

        if ($overlapsLunch) {
            continue;
        }

        $times[] = date('H:i:s', $time);
    }

    $dailyLimit = isset($availability->patients_per_day)
        && (int) $availability->patients_per_day > 0
            ? (int) $availability->patients_per_day
            : 10;

    return array_slice($times, 0, $dailyLimit);
}

    /**
     * Cancel a patient's appointment.
     */
    public function cancelAppointment(Request $request, $id)
    {
        $patientId = $this->authenticatedPatientId();

        if (!$patientId) {
            return $this->loginRedirect();
        }

        $appointment = DB::table('appointments')
            ->where('id', $id)
            ->where('patient_id', $patientId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();

        if (!$appointment) {
            return back()->with(
                'error',
                'Invalid appointment or cannot be cancelled.'
            );
        }

        $updated = DB::table('appointments')
            ->where('id', $id)
            ->where('patient_id', $patientId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->update([
                'status' => 'cancelled',
                'updated_at' => now(),
            ]);

        if ($updated) {
            return redirect()
                ->route('patient.appointment-status')
                ->with(
                    'success',
                    'Appointment cancelled successfully!'
                );
        }

        return back()->with(
            'error',
            'Error cancelling appointment. Please try again.'
        );

    }
   
    /**
     * Display patient notifications.
     */
    public function notifications()
    {
        $patientId = $this->authenticatedPatientId();

        if (!$patientId) {
            return $this->loginRedirect();
        }

        $patient = DB::table('patients')
            ->where('id', $patientId)
            ->first();

        if (!$patient) {
            return $this->loginRedirect();
        }

       $notifications = DB::table('notifications as n')
    ->leftJoin('appointments as a', 'n.appointment_id', '=', 'a.id')
    ->leftJoin('doctors as d', 'a.doctor_id', '=', 'd.id')
    ->leftJoin('appointment_reschedule_requests as arr', function ($join) {
        $join->on('n.appointment_id', '=', 'arr.appointment_id')
            ->where('arr.status', '=', 'pending')
            ->where('arr.requested_by', '=', 'doctor');
    })
    ->where('n.patient_id', $patientId)
    ->select(
        'n.id',
        'n.patient_id',
        'n.appointment_id',
        'n.title',
        'n.message',
        'n.type',
        'n.is_read',
        'n.created_at',
        'n.updated_at',
        'a.appointment_date',
        'a.appointment_time',
        'a.appointment_type',
        'a.status as appointment_status',
        'd.first_name as doctor_first_name',
        'd.last_name as doctor_last_name',
        'arr.id as reschedule_request_id',
        'arr.new_date as reschedule_new_date',
        'arr.new_time as reschedule_new_time',
        'arr.reason as reschedule_reason'
    )
    ->orderByDesc('n.created_at')
    ->limit(50)
    ->get();

        $unreadCount = DB::table('notifications')
            ->where('patient_id', $patientId)
            ->where('is_read', 0)
            ->count();

        $lastNotificationId = $notifications->max('id') ?? 0;

        return view('patients.notifications', [
            'patient' => $patient,
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
            'lastNotificationId' => $lastNotificationId,
        ]);
    }

    /**
     * Mark one notification as read.
     */
    public function markNotificationAsRead(Request $request)
    {
        $patientId = $this->authenticatedPatientId();

        if (!$patientId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        $validated = $request->validate([
            'notification_id' => ['required', 'integer']
        ]);

        $updated = DB::table('notifications')
            ->where('id', $validated['notification_id'])
            ->where('patient_id', $patientId)
            ->where('is_read', 0)
            ->update([
                'is_read' => 1,
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'updated' => $updated > 0,
        ]);
    }

    /**
     * Mark all patient notifications as read.
     */
    public function markAllNotificationsAsRead()
    {
        $patientId = $this->authenticatedPatientId();

        if (!$patientId) {
            return $this->loginRedirect();
        }

        DB::table('notifications')
            ->where('patient_id', $patientId)
            ->where('is_read', 0)
            ->update([
                'is_read' => 1,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('patient.notifications')
            ->with('success', 'All notifications marked as read!');
    }

    /**
     * Return the patient's unread notification count.
     */
    public function getUnreadNotificationCount()
    {
        $patientId = $this->authenticatedPatientId();

        if (!$patientId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        $count = DB::table('notifications')
            ->where('patient_id', $patientId)
            ->where('is_read', 0)
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }

    /**
     * Get new notifications for real-time polling.
     */
    public function getNewNotifications(Request $request)
    {
        $patientId = $this->authenticatedPatientId();

        if (!$patientId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        $lastId = $request->query('last_id', 0);

        if (!is_numeric($lastId) || (int) $lastId < 0) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid notification ID.'
            ], 422);
        }

    $notifications = DB::table('notifications as n')
    ->leftJoin('appointments as a', 'n.appointment_id', '=', 'a.id')
    ->leftJoin('doctors as d', 'a.doctor_id', '=', 'd.id')
    ->leftJoin('appointment_reschedule_requests as arr', function ($join) {
        $join->on('n.appointment_id', '=', 'arr.appointment_id')
            ->where('arr.status', '=', 'pending')
            ->where('arr.requested_by', '=', 'doctor');
    })
    ->where('n.patient_id', $patientId)
    ->where('n.id', '>', (int) $lastId)
    ->select(
        'n.id',
        'n.patient_id',
        'n.appointment_id',
        'n.title',
        'n.message',
        'n.type',
        'n.is_read',
        'n.created_at',
        'n.updated_at',
        'a.appointment_date',
        'a.appointment_time',
        'a.appointment_type',
        'a.status as appointment_status',
        'd.first_name as doctor_first_name',
        'd.last_name as doctor_last_name',
        'arr.id as reschedule_request_id',
        'arr.new_date as reschedule_new_date',
        'arr.new_time as reschedule_new_time',
        'arr.reason as reschedule_reason'
    )
    ->orderBy('n.id')
    ->limit(50)
    ->get();

        $unreadCount = DB::table('notifications')
            ->where('patient_id', $patientId)
            ->where('is_read', 0)
            ->count();

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
            'last_id' => $notifications->max('id') ?? (int) $lastId,
        ]);
    }

}
