<?php include('../includes/db.php');

$id = $_GET['id'];
$res = mysqli_query($conn, "DELETE FROM sales WHERE id = $id");

if ($res) {
    echo "<script>alert('Sale Deleted'); window.location.href='view_sales.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
