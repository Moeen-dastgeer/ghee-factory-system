<?php
include('../includes/db.php');

// چیک کریں کہ ID آیا ہے یا نہیں
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // ڈیلیٹ کوئری
    $query = "DELETE FROM suppliers WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Supplier deleted successfully'); window.location.href='view_suppliers.php';</script>";
    } else {
        echo "Error deleting supplier: " . mysqli_error($conn);
    }

} else {
    echo "<script>alert('Invalid Request'); window.location.href='view_suppliers.php';</script>";
}
?>
