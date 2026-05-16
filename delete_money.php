<?php
include '../db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM monetary_donations  WHERE id=$id");

header("Location: ../admin_dashboard.php");
exit;
?>