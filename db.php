<?php
$host = "localhost";   // Máy chủ
$user = "root";        // Tài khoản mặc định của MySQL
$pass = "";            // Mật khẩu (mặc định XAMPP thường để trống)
$dbname = "qlsanpham"; // Tên database bạn vừa tạo

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
