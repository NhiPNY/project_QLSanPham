<?php
session_start();
session_unset();
session_destroy();

// xóa cookie nếu có
setcookie("username", "", time() - 3600, "/");
setcookie("user_id", "", time() - 3600, "/");

header("Location: index.php");
exit();
