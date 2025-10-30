<?php include('../includes/db.php');

$date = $_POST['expense_date'];
$category = $_POST['category'];
$description = $_POST['description'];
$amount = $_POST['amount'];

$query = "INSERT INTO expenses (expense_date, category, description, amount)
          VALUES ('$date', '$category', '$description', '$amount')";

$res = mysqli_query($conn, $query);

if($res){
    echo "<script>alert('Expense added'); window.location.href='view_expenses.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
