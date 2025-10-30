<?php include('../includes/db.php');

$id = $_GET['id'];
$res = mysqli_query($conn, "DELETE FROM expenses WHERE id = $id");

if($res){
    echo "<script>alert('Expense deleted'); window.location.href='view_expenses.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
