<?php include('../includes/db.php');

$date = $_POST['entry_date'];
$desc = $_POST['description'];
$debit = $_POST['debit_account'];
$credit = $_POST['credit_account'];
$amount = $_POST['amount'];

$query = "INSERT INTO journal_entries (entry_date, description, debit_account, credit_account, amount)
          VALUES ('$date', '$desc', '$debit', '$credit', '$amount')";

$res = mysqli_query($conn, $query);

if($res){
    echo "<script>alert('Journal Entry Added'); window.location.href='view_journals.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
