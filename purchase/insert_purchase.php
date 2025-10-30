<?php
include('../includes/db.php');

$purchase_date = $_POST['purchase_date'];
$supplier_id = $_POST['supplier_id'];
$item_name = $_POST['item_name'];
$quantity = $_POST['quantity'];
$unit_price = $_POST['unit_price'];
$total_price = $_POST['total_price'];
$payment_status = $_POST['payment_status'];
$paid_amount = $_POST['paid_amount'];
$notes = $_POST['notes'];

if(empty($paid_amount)) $paid_amount = 0;

$query = "INSERT INTO purchases (purchase_date, supplier_id, item_name, quantity, unit_price, total_price, payment_status, paid_amount, notes)
          VALUES ('$purchase_date', '$supplier_id', '$item_name', '$quantity', '$unit_price', '$total_price', '$payment_status', '$paid_amount', '$notes')";

$result = mysqli_query($conn, $query);

if ($result) {
    echo "<script>alert('Purchase Added Successfully'); window.location.href='view_purchases.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
