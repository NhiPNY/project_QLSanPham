<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}
include "../db.php";

// ===== Xử lý thêm mới =====
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add"])) {
    $name = $_POST["name"];
    $address = $_POST["address"];
    $phone = $_POST["phone"];

    $stmt = $conn->prepare("INSERT INTO suppliers (name, address, phone) VALUES (?,?,?)");
    $stmt->bind_param("sss", $name, $address, $phone);
    $stmt->execute();
    header("Location: suppliers.php");
    exit();
}

// ===== Xử lý xóa =====
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $conn->query("DELETE FROM suppliers WHERE id=$id");
    header("Location: suppliers.php");
    exit();
}

// ===== Xử lý cập nhật =====
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $address = $_POST["address"];
    $phone = $_POST["phone"];

    $stmt = $conn->prepare("UPDATE suppliers SET name=?, address=?, phone=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $address, $phone, $id);
    $stmt->execute();
    header("Location: suppliers.php");
    exit();
}

// ===== Lấy danh sách nhà cung cấp =====
$suppliers = $conn->query("SELECT * FROM suppliers");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quản lý Nhà cung cấp</title>
</head>
<body>
<h2>Quản lý Nhà cung cấp</h2>

<!-- Form thêm nhà cung cấp -->
<h3>Thêm nhà cung cấp</h3>
<form method="post">
    Tên: <input type="text" name="name" required>
    Địa chỉ: <input type="text" name="address" required>
    Số điện thoại: <input type="text" name="phone" required>
    <button type="submit" name="add">Thêm</button>
</form>

<hr>

<!-- Danh sách nhà cung cấp -->
<h3>Danh sách nhà cung cấp</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>Tên</th>
        <th>Địa chỉ</th>
        <th>SĐT</th>
        <th>Hành động</th>
    </tr>
    <?php while ($s = $suppliers->fetch_assoc()) { ?>
    <tr>
        <form method="post">
            <td><input type="text" name="name" value="<?= $s['name'] ?>"></td>
            <td><input type="text" name="address" value="<?= $s['address'] ?>"></td>
            <td><input type="text" name="phone" value="<?= $s['phone'] ?>"></td>
            <td>
                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                <button type="submit" name="update">Cập nhật</button>
                <a href="?delete=<?= $s['id'] ?>" onclick="return confirm('Xóa nhà cung cấp này?')">Xóa</a>
            </td>
        </form>
    </tr>
    <?php } ?>
</table>

<br>
<a href="../index.php">⬅ Về trang chủ</a> | 
<a href="products.php">Quản lý sản phẩm</a>
</body>
</html>
