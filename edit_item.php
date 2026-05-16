<?php
include '../db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM item_donations WHERE id=$id");

if ($result->num_rows == 0) {
    die("Record not found.");
}

$row = $result->fetch_assoc();
?>

<form action="update_item.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

Item Name:<br>
<input type="text" name="item_name" value="<?php echo $row['item_name']; ?>"><br><br>

Quantity:<br>
<input type="number" name="quantity" value="<?php echo $row['quantity']; ?>"><br><br>

First Name:<br>
<input type="text" name="first_name" value="<?php echo $row['first_name']; ?>"><br><br>

Last Name:<br>
<input type="text" name="last_name" value="<?php echo $row['last_name']; ?>"><br><br>

<button type="submit">Update</button>

</form>