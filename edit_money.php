<?php
include '../db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM monetary_donations  WHERE id=$id");

if ($result->num_rows == 0) {
    die("Record not found.");
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Money Donation</title>
</head>
<body>

<h2>Edit Donation</h2>

<form action="update_money.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

Amount:<br>
<input type="number" name="amount" value="<?php echo $row['amount']; ?>"><br><br>

First Name:<br>
<input type="text" name="first_name" value="<?php echo $row['first_name']; ?>"><br><br>

Last Name:<br>
<input type="text" name="last_name" value="<?php echo $row['last_name']; ?>"><br><br>

Email:<br>
<input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

Contact:<br>
<input type="text" name="contact" value="<?php echo $row['contact']; ?>"><br><br>

Address:<br>
<input type="text" name="address" value="<?php echo $row['address']; ?>"><br><br>

<button type="submit">Update</button>

</form>

</body>
</html>