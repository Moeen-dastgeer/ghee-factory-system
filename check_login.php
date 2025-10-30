<?php
session_start();
include('includes/db.php');

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE username = '$username' AND status = 1";
$res = mysqli_query($conn, $query);

if (mysqli_num_rows($res) == 1) {
    $row = mysqli_fetch_assoc($res);

    // 🔐 Verify password
    if (password_verify($password, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $now = date('Y-m-d H:i:s');
        mysqli_query($conn, "UPDATE users SET last_login = '$now' WHERE id = {$row['id']}");
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Incorrect password'); window.location.href='login.php';</script>";
    }
} else {
    echo "<script>alert('User not found or inactive'); window.location.href='login.php';</script>";
}
?>
