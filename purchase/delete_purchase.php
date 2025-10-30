<?php
include('../includes/db.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "DELETE FROM purchases WHERE id = $id";
    $res = mysqli_query($conn, $query);

    if($res){
        echo "<script>alert('Purchase deleted'); window.location.href='view_purchases.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "<script>alert('Invalid request'); window.location.href='view_purchases.php';</script>";
}
?>
