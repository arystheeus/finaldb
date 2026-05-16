<?php
include '../db.php';

$id = $_POST['id'];
$item_name = $_POST['item_name'];
$quantity = $_POST['quantity'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];

$sql = "UPDATE item_donations 
SET item_name=?, quantity=?, first_name=?, last_name=?
WHERE id=?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

/// Bind parameters
$stmt->bind_param(
    "sissi",
    $item_name,
    $quantity,
    $first_name,
    $last_name,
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