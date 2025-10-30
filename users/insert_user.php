<?php include('../includes/db.php');

$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

// 🔐 Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password, role) 
          VALUES ('$username', '$hashed_password', '$role')";

$res = mysqli_query($conn, $query);

if ($res) {
    echo "<script>alert('User added'); window.location.href='manage_users.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
