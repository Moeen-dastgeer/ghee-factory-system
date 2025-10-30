<?php
include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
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

    $query = "UPDATE purchases SET
                purchase_date = '$purchase_date',
                supplier_id = '$supplier_id',
                item_name = '$item_name',
                quantity = '$quantity',
                unit_price = '$unit_price',
                total_price = '$total_price',
                payment_status = '$payment_status',
                paid_amount = '$paid_amount',
                notes = '$notes'
              WHERE id = $id";

    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Purchase updated successfully'); window.location.href='view_purchases.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "<script>alert('Invalid Request'); window.location.href='view_purchases.php';</script>";
}
?>
