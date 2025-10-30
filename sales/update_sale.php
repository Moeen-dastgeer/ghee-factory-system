<?php include('../includes/db.php');

$id = $_POST['id'];
$sale_date = $_POST['sale_date'];
$customer_id = $_POST['customer_id'];
$item_name = $_POST['item_name'];
$quantity = $_POST['quantity'];
$unit_price = $_POST['unit_price'];
$total_price = $_POST['total_price'];
$payment_type = $_POST['payment_type'];
$received_amount = $_POST['received_amount'];
$notes = $_POST['notes'];

$query = "UPDATE sales SET 
          sale_date = '$sale_date',
          customer_id = '$customer_id',
          item_name = '$item_name',
          quantity = '$quantity',
          unit_price = '$unit_price',
          total_price = '$total_price',
          payment_type = '$payment_type',
          received_amount = '$received_amount',
          notes = '$notes'
          WHERE id = $id";

$res = mysqli_query($conn, $query);

if ($res) {
    echo "<script>alert('Sale Updated'); window.location.href='view_sales.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
