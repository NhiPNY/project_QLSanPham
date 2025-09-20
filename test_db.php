<?php
include "db.php";

$sql = "SELECT DATABASE() as db";
$result = $conn->query($sql);

if ($result) {
    $row = $result->fetch_assoc();
    echo "Kết nối thành công! Database đang dùng: " . $row['db'];
} else {
    echo "Kết nối thất bại!";
}
?>
