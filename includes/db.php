<?php
$host = "localhost"; // ہوسٹ نیم
$user = "root";      // یوزر نیم (XAMPP کے لیے عام طور پر root ہوتا ہے)
$password = "";      // پاسورڈ (XAMPP میں خالی ہوتا ہے)
$dbname = "ghee_factory"; // اپنا ڈیٹا بیس نیم یہاں دیں

// کنکشن بنائیں
$conn = mysqli_connect($host, $user, $password, $dbname);

// چیک کریں کنکشن صحیح بنا ہے یا نہیں
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
