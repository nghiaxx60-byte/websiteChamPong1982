<?php
// ===== FILE: xulydangnhap.php =====
// CHỨC NĂNG: Xử lý đăng nhập: kiểm tra tài khoản, lưu id, họ tên, quyền vào session
session_start();
require_once "dbcon.php";
$db = new dbcon();
$db->KetNoi();
$username = isset($_POST['username']) ? trim($_POST['username']) : "";
$password = isset($_POST['password']) ? $_POST['password'] : "";
$tu = isset($_POST['tu']) ? $_POST['tu'] : "";
$r = ($username != "" && $password != "") ? $db->XuLyDangNhap($username, $password) : null;
if ($r) {
    // Đổi mã session mới cho an toàn (giỏ hàng trong session vẫn được giữ lại)
    session_regenerate_id(true);
    $_SESSION['id'] = $r['id'];
    $_SESSION['hoten'] = $r['hoten'];
    $_SESSION['quyen'] = $r['quyen'];
    if ($r['quyen'] == "admin") { header("Location: admin/trangchuquantri.php"); }
    elseif ($tu == "giohang") { header("Location: giohang.php"); }
    elseif ($tu == "lichsumuahang") { header("Location: lichsumuahang.php"); }
    else { header("Location: trangchu.php"); }
} else {
    header("Location: dangnhap.php?loi=" . urlencode("Sai tên đăng nhập hoặc mật khẩu.") . "&tu=" . urlencode($tu));
}
$db->Dong();
exit();
?>
