<?php
include('../includes/db.php'); 


$supplier_name = $_POST['supplier_name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$company_name = $_POST['company_name'];
$bank_details = $_POST['bank_details'];
$opening_balance = $_POST['opening_balance'];
$status = $_POST['status'];


if(empty($opening_balance)) $opening_balance = 0;


$query = "INSERT INTO suppliers (supplier_name, phone, address, company_name, bank_details, opening_balance, status)
          VALUES ('$supplier_name', '$phone', '$address', '$company_name', '$bank_details', '$opening_balance', '$status')";

$result = mysqli_query($conn, $query);

if($result){
    echo "<script>alert('Supplier added successfully'); window.location.href='view_suppliers.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
