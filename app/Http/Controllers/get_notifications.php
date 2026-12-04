<?php
session_start();
require_once 'db.php';

// Check if user is logged in as a patient
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'patient') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$patient_id = $_SESSION['user_id'];

// Get last notification ID from request (for incremental updates)
$last_notification_id = isset($_GET['last_id']) ? (int)$_GET['last_id'] : 0;

// Get notifications for the patient (only new ones if last_id is provided)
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

$stmt = $conn->prepare($notifications_query);
if ($last_notification_id > 0) {
    $stmt->bind_param("ii", $patient_id, $last_notification_id);
} else {
    $stmt->bind_param("i", $patient_id);
}
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($notification = $result->fetch_assoc()) {
    $notifications[] = $notification;
}

// Get unread count
$unread_query = "SELECT COUNT(*) as unread_count FROM notifications WHERE patient_id = ? AND is_read = 0";
$stmt = $conn->prepare($unread_query);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$unread_result = $stmt->get_result()->fetch_assoc();
$unread_count = $unread_result['unread_count'];

// Return JSON response
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'notifications' => $notifications,
    'unread_count' => $unread_count,
    'last_id' => !empty($notifications) ? max(array_column($notifications, 'id')) : $last_notification_id
]);
?>
