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
$response = ['success' => false, 'message' => ''];

// Check if notification_id is provided
if (!isset($_POST['notification_id'])) {
    $response['message'] = 'Notification ID is required';
    echo json_encode($response);
    exit();
}

$notification_id = $_POST['notification_id'];

// Mark notification as read
$success = markNotificationAsRead($notification_id, $patient_id);

if ($success) {
    $response['success'] = true;
    $response['message'] = 'Notification marked as read';
} else {
    $response['message'] = 'Failed to mark notification as read';
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
