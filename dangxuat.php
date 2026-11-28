<?php
// ===== FILE: dangxuat.php ===== Đăng xuất: hủy session rồi về trang chủ
session_start();
$_SESSION = array();
session_destroy();
header("Location: trangchu.php");
exit();
?>
