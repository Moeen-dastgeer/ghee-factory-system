<?php
include('../includes/db.php');

$sale_date = $_POST['sale_date'];
$customer_id = $_POST['customer_id'];
$item_name = $_POST['item_name'];
$quantity = $_POST['quantity'];
$unit_price = $_POST['unit_price'];
$total_price = $_POST['total_price'];
$payment_type = $_POST['payment_type'];
$received_amount = $_POST['received_amount'];
$notes = $_POST['notes'];

if(empty($received_amount)) $received_amount = 0;

$query = "INSERT INTO sales (sale_date, customer_id, item_name, quantity, unit_price, total_price, payment_type, received_amount, notes)
          VALUES ('$sale_date', '$customer_id', '$item_name', '$quantity', '$unit_price', '$total_price', '$payment_type', '$received_amount', '$notes')";

$result = mysqli_query($conn, $query);

if ($result) {
    echo "<script>alert('Sale Added Successfully'); window.location.href='view_sales.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
