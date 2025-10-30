<?php
include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $supplier_name = $_POST['supplier_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $company_name = $_POST['company_name'];
    $bank_details = $_POST['bank_details'];
    $opening_balance = $_POST['opening_balance'];
    $status = $_POST['status'];

    // Default value check
    if (empty($opening_balance)) $opening_balance = 0;

    $query = "UPDATE suppliers SET 
                supplier_name = '$supplier_name',
                phone = '$phone',
                address = '$address',
                company_name = '$company_name',
                bank_details = '$bank_details',
                opening_balance = '$opening_balance',
                status = '$status'
              WHERE id = $id";

    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Supplier updated successfully'); window.location.href='view_suppliers.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "<script>alert('Invalid Request'); window.location.href='view_suppliers.php';</script>";
}
?>
