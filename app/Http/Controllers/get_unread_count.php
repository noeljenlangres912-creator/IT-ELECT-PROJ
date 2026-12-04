<?php
session_start();
require_once 'db.php';
require_once 'notification_helper.php';

// Check if user is logged in as a patient
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'patient') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$patient_id = $_SESSION['user_id'];

// Get unread count
$unread_count = getUnreadNotificationCount($patient_id);

// Return JSON response
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'count' => $unread_count
]);
?>
