<?php include('../includes/db.php');

$id = $_POST['id'];
$item_name = $_POST['item_name'];
$quantity = $_POST['quantity'];
$unit = $_POST['unit'];
$min_stock_alert = $_POST['min_stock_alert'];

$query = "UPDATE inventory SET 
            item_name = '$item_name',
            quantity = '$quantity',
            unit = '$unit',
            min_stock_alert = '$min_stock_alert'
          WHERE id = $id";

$res = mysqli_query($conn, $query);

if($res){
    echo "<script>alert('Inventory updated'); window.location.href='view_inventory.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
