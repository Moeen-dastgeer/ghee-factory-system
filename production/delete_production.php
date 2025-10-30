<?php include('../includes/db.php');

$id = $_GET['id'];
$query = "DELETE FROM production WHERE id = $id";
$res = mysqli_query($conn, $query);

if($res){
    echo "<script>alert('Production deleted'); window.location.href='view_production.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
