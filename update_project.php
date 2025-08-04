<?php
session_start();
include 'db_connection.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in.']);
    exit();
}

$engineer_id = $_SESSION['user_id'];

// Validate required fields
$required = ['project_id', 'project_title', 'client_name', 'description', 'start_date', 'end_date', 'status'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        echo json_encode(['success' => false, 'message' => 'Missing field: ' . $field]);
        exit();
    }
}

$project_id = intval($_POST['project_id']);
$project_title = $conn->real_escape_string($_POST['project_title']);
$client_name = $conn->real_escape_string($_POST['client_name']);
$description = $conn->real_escape_string($_POST['description']);
$start_date = $conn->real_escape_string($_POST['start_date']);
$end_date = $conn->real_escape_string($_POST['end_date']);
$status = $conn->real_escape_string($_POST['status']);

// Only allow update if the project belongs to this engineer
$sql = "UPDATE projects SET project_title='$project_title', client_name='$client_name', description='$description', start_date='$start_date', end_date='$end_date', status='$status' WHERE id='$project_id' AND engineer_id='$engineer_id'";

if ($conn->query($sql)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
