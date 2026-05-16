<?php
include '../db.php';

$drive = $_POST['drive'] ?? null;
$amount = $_POST['amount'] ?? null;
$first_name = $_POST['first_name'] ?? null;
$last_name = $_POST['last_name'] ?? null;
$email = $_POST['email'] ?? null;
$contact = $_POST['contact'] ?? null;
$address = $_POST['address'] ?? null;

if (!$drive || !$amount || !$first_name || !$last_name || !$email) {
    die("Missing required fields.");
}

$sql = "INSERT INTO monetary_donations 
(drive, amount, first_name, last_name, email, contact, address)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "sdsssss",
    $drive,
    $amount,
    $first_name,
    $last_name,
    $email,
    $contact,
    $address
);

if ($stmt->execute()) {
    header("Location: ../thank_you.php?type=money");
    exit();
} else {
    die("Execute failed: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>