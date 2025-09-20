<?php
session_start();
include "db.php";

// Xử lý tìm kiếm
$search = isset($_GET["search"]) ? $_GET["search"] : "";

// Xử lý lọc theo nhà cung cấp
$supplier_id = isset($_GET["supplier"]) ? intval($_GET["supplier"]) : 0;

// Truy vấn sản phẩm
$sql = "SELECT p.*, s.name as supplier_name 
        FROM products p 
        JOIN suppliers s ON p.supplier_id = s.id 
        WHERE 1 ";

if ($search != "") {
    $sql .= " AND p.name LIKE '%$search%'";
}
if ($supplier_id > 0) {
    $sql .= " AND p.supplier_id = $supplier_id";
}
$products = $conn->query($sql);

// Lấy danh sách nhà cung cấp (để hiển thị menu)
$suppliers = $conn->query("SELECT * FROM suppliers");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Trang chủ - Quản lý Sản phẩm</title>
</head>
<body>
<h2>Danh sách sản phẩm</h2>

<!-- Menu lọc theo nhà cung cấp -->
<form method="get" style="margin-bottom:10px;">
    <label>Lọc theo nhà cung cấp:</label>
    <select name="supplier" onchange="this.form.submit()">
        <option value="0">-- Tất cả --</option>
        <?php while ($s = $suppliers->fetch_assoc()) { ?>
            <option value="<?= $s['id'] ?>" <?= ($supplier_id == $s['id']) ? "selected" : "" ?>>
                <?= $s['name'] ?>
            </option>
        <?php } ?>
    </select>
</form>

<!-- Thanh tìm kiếm sản phẩm -->
<form method="get" style="margin-bottom:20px;">
    <input type="text" name="search" placeholder="Tìm sản phẩm..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Tìm</button>
</form>

<!-- Bảng danh sách sản phẩm -->
<table border="1" cellpadding="5">
    <tr>
        <th>Tên SP</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Nhà cung cấp</th>
    </tr>
    <?php while ($p = $products->fetch_assoc()) { ?>
    <tr>
        <td><?= $p['name'] ?></td>
        <td><?= $p['price'] ?></td>
        <td><?= $p['quantity'] ?></td>
        <td><?= $p['supplier_name'] ?></td>
    </tr>
    <?php } ?>
</table>

<hr>

<!-- Link đến trang quản trị -->
<?php if (isset($_SESSION["user_id"])) { ?>
    <p>Xin chào, <?= $_SESSION["username"] ?> | <a href="logout.php">Đăng xuất</a></p>
    <a href="admin/products.php">Quản lý sản phẩm</a> | 
    <a href="admin/suppliers.php">Quản lý nhà cung cấp</a>
<?php } else { ?>
    <a href="login.php">Đăng nhập</a> | 
    <a href="register.php">Đăng ký</a> | 
    <a href="forgot_password.php">Quên mật khẩu</a>
<?php } ?>

</body>
</html> 