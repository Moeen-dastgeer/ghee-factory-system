<?php include('../includes/db.php');

$id = $_GET['id'];
$query = "UPDATE users SET status = 0 WHERE id = $id";
$res = mysqli_query($conn, $query);

if ($res) {
    echo "<script>alert('User deactivated'); window.location.href='manage_users.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
