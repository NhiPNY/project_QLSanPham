<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $remember = isset($_POST["remember"]);

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hash);
        $stmt->fetch();
        if (password_verify($password, $hash)) {
            $_SESSION["user_id"] = $id;
            $_SESSION["username"] = $username;

            // Nếu chọn "ghi nhớ đăng nhập" thì lưu cookie 7 ngày
            if ($remember) {
                setcookie("username", $username, time() + (86400 * 7), "/");
                setcookie("user_id", $id, time() + (86400 * 7), "/");
            }

            header("Location: index.php");
            exit();
        } else {
            $message = "Sai mật khẩu!";
        }
    } else {
        $message = "Không tìm thấy tài khoản!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Đăng nhập</title></head>
<body>
<h2>Đăng nhập</h2>
<form method="post">
    Username: <input type="text" name="username" required><br>
    Mật khẩu: <input type="password" name="password" required><br>
    <label><input type="checkbox" name="remember"> Ghi nhớ đăng nhập</label><br>
    <button type="submit">Đăng nhập</button>
</form>
<p style="color:red;"><?= $message ?></p>
<a href="register.php">Đăng ký</a> | 
<a href="forgot_password.php">Quên mật khẩu</a> | 
<a href="index.php">Trang chủ</a>
</body>
</html>
