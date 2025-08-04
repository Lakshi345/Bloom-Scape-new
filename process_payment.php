<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cardName = $_POST['cardName'] ?? '';
    $cardNumber = $_POST['cardNumber'] ?? '';
    $expiry = $_POST['expiry'] ?? '';
    $cvv = $_POST['cvv'] ?? '';
    $amount = $_POST['amount'] ?? '';
    
    // Basic validation (you can add more)
    if ($cardName && $cardNumber && $expiry && $cvv && $amount) {
        // Only save last 4 digits of card number for security
        $last4 = substr(preg_replace('/\D/', '', $cardNumber), -4);
        $masked_card = str_repeat('X', 12) . $last4;
        // Only save last digit of CVV
        $cvv_last = 'XX' . substr($cvv, -1);
        $stmt = $conn->prepare("INSERT INTO payments (card_name, card_number, expiry, cvv, amount, status) VALUES (?, ?, ?, ?, ?, ?)");
        $status = 'Payment Successful';
        $stmt->bind_param("ssssss", $cardName, $masked_card, $expiry, $cvv_last, $amount, $status);
        if ($stmt->execute()) {
            echo "<script>alert('Payment Success!'); window.location.href='portfolio.php?payment=success';</script>";
            exit();
        } else {
            echo "<script>alert('Payment Failed!'); window.location.href='payments.php?payment=fail';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Missing fields!'); window.location.href='payments.php?payment=fail';</script>";
        exit();
    }
} else {
    header('Location: payments.php');
    exit();
}
