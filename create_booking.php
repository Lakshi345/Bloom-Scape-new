<?php
session_start();
include 'db_connection.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];
$client_sql = "SELECT email FROM user WHERE id = '$user_id' LIMIT 1";
$client_result = $conn->query($client_sql);
if (!$client_result || $client_result->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit();
}
$client = $client_result->fetch_assoc();
$email = $client['email'];

$service_type = trim($_POST['service_type'] ?? '');
$appointment_date = trim($_POST['appointment_date'] ?? '');
$time_slot = trim($_POST['time_slot'] ?? '');

if (!$service_type || !$appointment_date || !$time_slot) {
    echo json_encode(['success' => false, 'message' => 'All fields required']);
    exit();
}

// Optional: check for duplicate booking for same date/time/email
$check = $conn->prepare("SELECT id FROM bookings WHERE email=? AND appointment_date=? AND time_slot=?");
$check->bind_param('sss', $email, $appointment_date, $time_slot);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'You already have a booking for this date and time.']);
    $check->close();
    exit();
}
$check->close();

// Insert booking (consultant and status default, created_at now)
$stmt = $conn->prepare("INSERT INTO bookings (email, service_type, appointment_date, time_slot, consultant, status, created_at) VALUES (?, ?, ?, ?, NULL, 'Pending', NOW())");
$stmt->bind_param('ssss', $email, $service_type, $appointment_date, $time_slot);
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
}
$stmt->close();
$conn->close();
?>
