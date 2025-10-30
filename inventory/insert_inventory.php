<?php include('../includes/db.php');

$item_name = $_POST['item_name'];
$quantity = $_POST['quantity'];
$unit = $_POST['unit'];
$min_stock_alert = $_POST['min_stock_alert'];

if(empty($min_stock_alert)) $min_stock_alert = 0;

$query = "INSERT INTO inventory (item_name, quantity, unit, min_stock_alert) 
          VALUES ('$item_name', '$quantity', '$unit', '$min_stock_alert')";

$result = mysqli_query($conn, $query);

if($result){
    echo "<script>alert('Item added to inventory'); window.location.href='view_inventory.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
