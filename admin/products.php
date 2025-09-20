<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}
include "../db.php";

// ===== Xử lý thêm sản phẩm =====
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add"])) {
    $name = $_POST["name"];
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];
    $supplier_id = $_POST["supplier_id"];

    $stmt = $conn->prepare("INSERT INTO products (name, price, quantity, supplier_id) VALUES (?,?,?,?)");
    $stmt->bind_param("sdii", $name, $price, $quantity, $supplier_id);
    $stmt->execute();
    header("Location: products.php");
    exit();
}

// ===== Xử lý cập nhật sản phẩm =====
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];
    $supplier_id = $_POST["supplier_id"];

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, quantity=?, supplier_id=? WHERE id=?");
    $stmt->bind_param("sdiii", $name, $price, $quantity, $supplier_id, $id);
    $stmt->execute();
    header("Location: products.php");
    exit();
}

// ===== Xử lý xóa sản phẩm =====
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: products.php");
    exit();
}

// ===== Lấy danh sách sản phẩm =====
$sql = "SELECT p.*, s.name as supplier_name 
        FROM products p 
        JOIN suppliers s ON p.supplier_id = s.id";
$products = $conn->query($sql);

// ===== Lấy danh sách nhà cung cấp =====
$suppliers = $conn->query("SELECT * FROM suppliers");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quản lý Sản phẩm</title>
</head>
<body>
<h2>Quản lý Sản phẩm</h2>

<!-- Form thêm sản phẩm -->
<h3>Thêm sản phẩm</h3>
<form method="post">
    Tên sản phẩm: <input type="text" name="name" required>
    Giá: <input type="number" step="0.01" name="price" required>
    Số lượng: <input type="number" name="quantity" required>
    Nhà cung cấp:
    <select name="supplier_id" required>
        <?php
        $suppliers->data_seek(0); // reset con trỏ
        while ($s = $suppliers->fetch_assoc()) { ?>
            <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
        <?php } ?>
    </select>
    <button type="submit" name="add">Thêm</button>
</form>

<hr>

<!-- Danh sách sản phẩm -->
<h3>Danh sách sản phẩm</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>Tên SP</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Nhà cung cấp</th>
        <th>Hành động</th>
    </tr>
    <?php
    // Lấy lại suppliers để dùng trong form update
    $suppliers2 = $conn->query("SELECT * FROM suppliers");
    while ($p = $products->fetch_assoc()) { ?>
    <tr>
        <form method="post">
            <td><input type="text" name="name" value="<?= $p['name'] ?>"></td>
            <td><input type="number" step="0.01" name="price" value="<?= $p['price'] ?>"></td>
            <td><input type="number" name="quantity" value="<?= $p['quantity'] ?>"></td>
            <td>
                <select name="supplier_id">
                    <?php
                    $suppliers2->data_seek(0); // reset con trỏ
                    while ($s = $suppliers2->fetch_assoc()) { ?>
                        <option value="<?= $s['id'] ?>" <?= ($p['supplier_id'] == $s['id']) ? "selected" : "" ?>>
                            <?= $s['name'] ?>
                        </option>
                    <?php } ?>
                </select>
            </td>
            <td>
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button type="submit" name="update">Cập nhật</button>
                <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Xóa sản phẩm này?')">Xóa</a>
            </td>
        </form>
    </tr>
    <?php } ?>
</table>

<br>
<a href="../index.php">⬅ Về trang chủ</a> | 
<a href="suppliers.php">Quản lý nhà cung cấp</a>
</body>
</html>
