<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $email = $_POST["email"];
    $phone = $_POST["phone"];

    // kiểm tra trùng username
    $check = $conn->prepare("SELECT id FROM users WHERE username=?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "Tên đăng nhập đã tồn tại!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, email, phone) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $username, $password, $email, $phone);
        $stmt->execute();
        $message = "Đăng ký thành công! <a href='login.php'>Đăng nhập</a>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Đăng ký</title></head>
<body>
<h2>Đăng ký</h2>
<form method="post">
    Username: <input type="text" name="username" required><br>
    Mật khẩu: <input type="password" name="password" required><br>
    Email: <input type="email" name="email" required><br>
    Phone: <input type="text" name="phone" required><br>
    <button type="submit">Đăng ký</button>
</form>
<p style="color:red;"><?= $message ?></p>
<a href="index.php">⬅ Trang chủ</a>
</body>
</html>
