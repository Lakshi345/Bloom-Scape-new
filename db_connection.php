<?php
$servername = "localhost";
$username = "root"; // Change if your DB username is different
$password = "";    // Change if your DB password is set
$dbname = "bloomscape"; // Change to your actual DB name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
