<?php
include "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];

    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Tạo mật khẩu mới (ngẫu nhiên 6 ký tự)
        $new_pass = substr(str_shuffle("abcdefghijklmnopqrstuvwxyz0123456789"), 0, 6);
        $hash = password_hash($new_pass, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $stmt->bind_param("ss", $hash, $email);
        $stmt->execute();

        $message = "Mật khẩu mới của bạn là: <b>$new_pass</b> (hãy đổi ngay sau khi đăng nhập)";
    } else {
        $message = "Không tìm thấy email!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Quên mật khẩu</title></head>
<body>
<h2>Quên mật khẩu</h2>
<form method="post">
    Nhập email: <input type="email" name="email" required><br>
    <button type="submit">Lấy lại mật khẩu</button>
</form>
<p style="color:red;"><?= $message ?></p>
<a href="login.php">Đăng nhập</a> | 
<a href="index.php">Trang chủ</a>
</body>
</html>
