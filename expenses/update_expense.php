<?php include('../includes/db.php');

$id = $_POST['id'];
$date = $_POST['expense_date'];
$category = $_POST['category'];
$description = $_POST['description'];
$amount = $_POST['amount'];

$query = "UPDATE expenses SET
            expense_date = '$date',
            category = '$category',
            description = '$description',
            amount = '$amount'
          WHERE id = $id";

$res = mysqli_query($conn, $query);

if($res){
    echo "<script>alert('Expense updated'); window.location.href='view_expenses.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
