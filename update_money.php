<?php
include '../db.php';

$id = $_POST['id'];
$amount = $_POST['amount'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$address = $_POST['address'];

$sql = "UPDATE monetary_donations 
SET amount=?, first_name=?, last_name=?, email=?, contact=?, address=?
WHERE id=?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "dsssssi",
    $amount,
    $first_name,
    $last_name,
    $email,
    $contact,
    $address,
    $id
);

if ($stmt->execute()) {
    echo "Updated successfully.";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>