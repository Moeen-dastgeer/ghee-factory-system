<?php include('../includes/db.php');

$id = $_POST['id'];
$username = $_POST['username'];
$role = $_POST['role'];
$status = $_POST['status'];
$new_password = $_POST['new_password'];

if (!empty($new_password)) {
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $query = "UPDATE users SET username = '$username', role = '$role', status = '$status', password = '$hashed_password' WHERE id = $id";
} else {
    $query = "UPDATE users SET username = '$username', role = '$role', status = '$status' WHERE id = $id";
}

$res = mysqli_query($conn, $query);

if ($res) {
    echo "<script>alert('User updated'); window.location.href='manage_users.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
