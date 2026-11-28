<?php
// ===== FILE: xulythanhtoan.php =====
// CHỨC NĂNG: Xử lý khi khách bấm "Tôi đã chuyển khoản" (demo): đổi trạng thái đơn sang Chờ xác nhận
session_start();
require_once "dbcon.php";
$db = new dbcon();
$db->KetNoi();
if (!isset($_SESSION['id'])) { header("Location: dangnhap.php?tu=lichsumuahang"); exit(); }
$madon = isset($_POST['madon']) ? (int)$_POST['madon'] : 0;
$db->XacNhanChuyenKhoan($madon, $_SESSION['id']);
$db->Dong();
header("Location: lichsumuahang.php?xem=" . $madon . "&ck=1");
exit();
?>
