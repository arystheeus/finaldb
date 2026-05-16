<?php
include '../db.php';

$drive = $_POST['drive'] ?? null;
$item_name = ucfirst(strtolower(trim($_POST['item_name'] ?? '')));
$quantity = $_POST['quantity'] ?? null;
$first_name = $_POST['first_name'] ?? null;
$last_name = $_POST['last_name'] ?? null;
$email = $_POST['email'] ?? null;
$contact = $_POST['contact'] ?? null;
$address = $_POST['address'] ?? null;

// basic validation
if (!$drive || !$item_name || !$quantity || !$first_name || !$last_name || !$email) {
    die("Missing required fields.");
}

$sql = "INSERT INTO item_donations 
(drive, item_name, quantity, first_name, last_name, email, contact, address)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "ssisssss",
    $drive,
    $item_name,
    $quantity,
    $first_name,
    $last_name,
    $email,
    $contact,
    $address
);

if ($stmt->execute()) {
    header("Location: ../thank_you.php?type=item");
    exit();
} else {
    die("Execute failed: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>