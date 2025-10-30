<?php include('../includes/db.php');

$id = $_GET['id'];
$res = mysqli_query($conn, "DELETE FROM inventory WHERE id = $id");

if($res){
    echo "<script>alert('Item deleted'); window.location.href='view_inventory.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
