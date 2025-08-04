<?php
// Handles engineer profile update (name, email, specialization, bio, password, photo)
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$id = intval($_POST['id']);
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$specialization = trim($_POST['specialization']);
$bio = trim($_POST['bio']);
$password = $_POST['password'];
$photo = $_FILES['photo'] ?? null;

// Check if email is unique (except for this user)
$check = $conn->query("SELECT id FROM user WHERE email = '" . $conn->real_escape_string($email) . "' AND id != $id");
if ($check && $check->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already in use.']);
    exit();
}

$photo_path = null;
if ($photo && $photo['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($photo['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Invalid photo type.']);
        exit();
    }
    $photo_path = 'profile_photos/engineer_' . $id . '_' . time() . '.' . $ext;
    move_uploaded_file($photo['tmp_name'], $photo_path);
}

$set = "name = '$name', email = '$email', specialization = '$specialization', bio = '$bio'";
if ($photo_path) {
    $set .= ", photo = '$photo_path'";
}
if (!empty($password)) {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $set .= ", password = '$hashed'";
}

$sql = "UPDATE user SET $set WHERE id = $id AND role = 'engineer'";
if ($conn->query($sql)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Update failed.']);
}
