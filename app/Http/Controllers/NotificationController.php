<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    // ==========================================
    // PATIENT AUTHENTICATION CHECK
    // ==========================================

    private function getPatientId()
    {
        if (
            !session()->has('user_id') ||
            session('user_type') !== 'patient'
        ) {
            return null;
        }

        return session('user_id');
    }


    // ==========================================
    // 1. GET NOTIFICATIONS
    // Original: get_notifications.php
    // ==========================================

    public function getNotifications(Request $request)
    {
        // Check if user is logged in as a patient
        $patient_id = $this->getPatientId();

        if (!$patient_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // Get last notification ID from request
        $last_notification_id = $request->input('last_id', 0);

        // Get notifications for the patient
        $notifications_query = "
            SELECT n.id, n.patient_id, n.appointment_id, n.title, n.message, n.type, n.is_read, n.created_at, n.updated_at,
                   a.appointment_date,
                   a.appointment_time,
                   a.appointment_type,
                   a.status as appointment_status,
                   d.first_name as doctor_first_name,
                   d.last_name as doctor_last_name
            FROM notifications n
            LEFT JOIN appointments a ON n.appointment_id = a.id
            LEFT JOIN doctors d ON a.doctor_id = d.id
            WHERE n.patient_id = ?
            " . ($last_notification_id > 0 ? "AND n.id > ?" : "") . "
            GROUP BY n.id
            ORDER BY n.created_at DESC
            LIMIT 50
        ";

        if ($last_notification_id > 0) {
            $notifications = DB::select(
                $notifications_query,
                [$patient_id, $last_notification_id]
            );
        } else {
            $notifications = DB::select(
                $notifications_query,
                [$patient_id]
            );
        }

        // Convert result into array
        $notifications = array_map(
            fn($notification) => (array) $notification,
            $notifications
        );

        // Get unread count
        $unread_query = "
            SELECT COUNT(*) as unread_count
            FROM notifications
            WHERE patient_id = ? AND is_read = 0
        ";

        $unread_result = DB::selectOne(
            $unread_query,
            [$patient_id]
        );

        $unread_count = $unread_result->unread_count;

        // Return JSON response
        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unread_count,
            'last_id' => !empty($notifications)
                ? max(array_column($notifications, 'id'))
                : $last_notification_id
        ]);
    }


    // ==========================================
    // 2. GET UNREAD COUNT
    // Original: get_unread_count.php
    // ==========================================

    public function getUnreadCount()
    {
        // Check if user is logged in as a patient
        $patient_id = $this->getPatientId();

        if (!$patient_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // Get unread count
        $unread_count = $this->getUnreadNotificationCount($patient_id);

        // Return JSON response
        return response()->json([
            'success' => true,
            'count' => $unread_count
        ]);
    }


    // ==========================================
    // 3. MARK NOTIFICATION AS READ
    // Original: mark_notification_read.php
    // ==========================================

    public function markAsRead(Request $request)
    {
        // Check if user is logged in as a patient
        $patient_id = $this->getPatientId();

        if (!$patient_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $response = [
            'success' => false,
            'message' => ''
        ];

        // Check if notification_id is provided
        if (!$request->has('notification_id')) {
            $response['message'] = 'Notification ID is required';

            return response()->json($response);
        }

        $notification_id = $request->input('notification_id');

        // Mark notification as read
        $success = $this->markNotificationAsRead(
            $notification_id,
            $patient_id
        );

        if ($success) {
            $response['success'] = true;
            $response['message'] = 'Notification marked as read';
        } else {
            $response['message'] = 'Failed to mark notification as read';
        }

        // Return JSON response
        return response()->json($response);
    }


    // ==========================================
    // 4. CREATE NOTIFICATION
    // Original: notification_helper.php
    // ==========================================

    public function createNotification(
        $patient_id,
        $appointment_id = null,
        $title = null,
        $message = null,
        $type = 'general'
    ) {
        // Check for duplicate notification within the last 5 minutes
        if ($appointment_id) {
            $duplicate_check_query = "
                SELECT id FROM notifications
                WHERE patient_id = ?
                AND appointment_id = ?
                AND title = ?
                AND type = ?
                AND created_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                LIMIT 1
            ";

            $duplicate = DB::selectOne(
                $duplicate_check_query,
                [$patient_id, $appointment_id, $title, $type]
            );

        } else {
            $duplicate_check_query = "
                SELECT id FROM notifications
                WHERE patient_id = ?
                AND appointment_id IS NULL
                AND title = ?
                AND type = ?
                AND created_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                LIMIT 1
            ";

            $duplicate = DB::selectOne(
                $duplicate_check_query,
                [$patient_id, $title, $type]
            );
        }

        // If duplicate found, return false
        if ($duplicate) {
            return false;
        }

        $query = "
            INSERT INTO notifications
            (patient_id, appointment_id, title, message, type)
            VALUES (?, ?, ?, ?, ?)
        ";

        return DB::insert(
            $query,
            [$patient_id, $appointment_id, $title, $message, $type]
        );
    }


    // ==========================================
    // 5. CREATE APPOINTMENT STATUS NOTIFICATION
    // Original: notification_helper.php
    // ==========================================

    public function createAppointmentStatusNotification(
        $appointment_id,
        $old_status,
        $new_status
    ) {
        // Get appointment details
        $query = "
            SELECT a.*, p.first_name as patient_first_name,
                   p.last_name as patient_last_name,
                   d.first_name as doctor_first_name,
                   d.last_name as doctor_last_name
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN doctors d ON a.doctor_id = d.id
            WHERE a.id = ?
        ";

        $appointment = DB::selectOne($query, [$appointment_id]);

        if (!$appointment) {
            return false;
        }

        $appointment = (array) $appointment;

        $patient_id = $appointment['patient_id'];

        $doctor_name = "Dr. " .
            $appointment['doctor_first_name'] . " " .
            $appointment['doctor_last_name'];

        $appointment_date = date(
            'M j, Y',
            strtotime($appointment['appointment_date'])
        );

        $appointment_time = date(
            'g:i A',
            strtotime($appointment['appointment_time'])
        );

        // Create appropriate message based on status change
        $title = "";
        $message = "";
        $type = "appointment_status";

        switch ($new_status) {

            case 'confirmed':
                $title = "Appointment Confirmed";
                $message = "Your appointment with {$doctor_name} on {$appointment_date} at {$appointment_time} has been confirmed. Please arrive 10 minutes before your scheduled time.";
                break;

            case 'completed':
                $title = "Appointment Completed";
                $message = "Your appointment with {$doctor_name} on {$appointment_date} at {$appointment_time} has been marked as completed. Thank you for choosing our healthcare services.";
                break;

            case 'cancelled':
                $title = "Appointment Cancelled";
                $message = "Your appointment with {$doctor_name} on {$appointment_date} at {$appointment_time} has been cancelled. Please contact us to reschedule if needed.";
                $type = "appointment_cancelled";
                break;

            case 'rescheduled':
                $title = "Appointment Rescheduled";
                $message = "Your appointment with {$doctor_name} has been rescheduled to {$appointment_date} at {$appointment_time}. Please update your calendar accordingly.";
                $type = "appointment_rescheduled";
                break;

            case 'no_show':
                $title = "Appointment - No Show";
                $message = "You missed your appointment with {$doctor_name} on {$appointment_date} at {$appointment_time}. Please contact us to reschedule.";
                break;

            default:
                $title = "Appointment Status Updated";
                $message = "Your appointment with {$doctor_name} on {$appointment_date} at {$appointment_time} status has been updated to: " . ucfirst($new_status);
                break;
        }

        return $this->createNotification(
            $patient_id,
            $appointment_id,
            $title,
            $message,
            $type
        );
    }


    // ==========================================
    // 6. CREATE NEW APPOINTMENT NOTIFICATION
    // Original: notification_helper.php
    // ==========================================

    public function createNewAppointmentNotification($appointment_id)
    {
        // Get appointment details
        $query = "
            SELECT a.*, p.first_name as patient_first_name,
                   p.last_name as patient_last_name,
                   d.first_name as doctor_first_name,
                   d.last_name as doctor_last_name
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN doctors d ON a.doctor_id = d.id
            WHERE a.id = ?
        ";

        $appointment = DB::selectOne($query, [$appointment_id]);

        if (!$appointment) {
            return false;
        }

        $appointment = (array) $appointment;

        $patient_id = $appointment['patient_id'];

        $doctor_name = "Dr. " .
            $appointment['doctor_first_name'] . " " .
            $appointment['doctor_last_name'];

        $appointment_date = date(
            'M j, Y',
            strtotime($appointment['appointment_date'])
        );

        $appointment_time = date(
            'g:i A',
            strtotime($appointment['appointment_time'])
        );

        $appointment_type = ucfirst(
            str_replace('_', ' ', $appointment['appointment_type'])
        );

        $title = "New Appointment Scheduled";

        $message = "Your {$appointment_type} appointment with {$doctor_name} has been scheduled for {$appointment_date} at {$appointment_time}. We'll notify you once it's confirmed.";

        return $this->createNotification(
            $patient_id,
            $appointment_id,
            $title,
            $message,
            'appointment_created'
        );
    }


    // ==========================================
    // 7. CREATE APPOINTMENT REMINDER
    // Original: notification_helper.php
    // ==========================================

    public function createAppointmentReminderNotification($appointment_id)
    {
        // Get appointment details
        $query = "
            SELECT a.*, p.first_name as patient_first_name,
                   p.last_name as patient_last_name,
                   d.first_name as doctor_first_name,
                   d.last_name as doctor_last_name
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN doctors d ON a.doctor_id = d.id
            WHERE a.id = ?
        ";

        $appointment = DB::selectOne($query, [$appointment_id]);

        if (!$appointment) {
            return false;
        }

        $appointment = (array) $appointment;

        $patient_id = $appointment['patient_id'];

        $doctor_name = "Dr. " .
            $appointment['doctor_first_name'] . " " .
            $appointment['doctor_last_name'];

        $appointment_date = date(
            'M j, Y',
            strtotime($appointment['appointment_date'])
        );

        $appointment_time = date(
            'g:i A',
            strtotime($appointment['appointment_time'])
        );

        $title = "Appointment Reminder";

        $message = "Reminder: You have an appointment with {$doctor_name} tomorrow ({$appointment_date}) at {$appointment_time}. Please arrive 10 minutes early.";

        return $this->createNotification(
            $patient_id,
            $appointment_id,
            $title,
            $message,
            'reminder'
        );
    }


    // ==========================================
    // 8. GET UNREAD NOTIFICATION COUNT
    // Original: notification_helper.php
    // ==========================================

    public function getUnreadNotificationCount($patient_id)
    {
        $query = "
            SELECT COUNT(*) as count
            FROM notifications
            WHERE patient_id = ? AND is_read = 0
        ";

        $result = DB::selectOne($query, [$patient_id]);

        return $result->count;
    }


    // ==========================================
    // 9. MARK NOTIFICATION AS READ
    // Original: notification_helper.php
    // ==========================================

    public function markNotificationAsRead(
        $notification_id,
        $patient_id
    ) {
        $query = "
            UPDATE notifications
            SET is_read = 1
            WHERE id = ? AND patient_id = ?
        ";

        return DB::update(
            $query,
            [$notification_id, $patient_id]
        ) > 0;
    }


    // ==========================================
    // 10. MARK ALL NOTIFICATIONS AS READ
    // Original: notification_helper.php
    // ==========================================

    public function markAllNotificationsAsRead($patient_id)
    {
        $query = "
            UPDATE notifications
            SET is_read = 1
            WHERE patient_id = ? AND is_read = 0
        ";

        return DB::statement($query, [$patient_id]);
    }
}
