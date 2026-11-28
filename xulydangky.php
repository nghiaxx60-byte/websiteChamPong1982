<?php
// ===== FILE: xulydangky.php =====
// CHỨC NĂNG: Xử lý đăng ký: kiểm tra dữ liệu rồi lưu vào bảng users (mật khẩu mã hóa md5)
require_once "dbcon.php";
$db = new dbcon();
$db->KetNoi();
$hoten = isset($_POST['hoten']) ? trim($_POST['hoten']) : "";
$username = isset($_POST['username']) ? trim($_POST['username']) : "";
$email = isset($_POST['email']) ? trim($_POST['email']) : "";
$password = isset($_POST['password']) ? $_POST['password'] : "";
$nhaplai = isset($_POST['nhaplai']) ? $_POST['nhaplai'] : "";
// KIỂM TRA DỮ LIỆU: bỏ trống, tên đăng nhập, độ dài mật khẩu, nhập lại, email
if ($hoten == "" || $username == "") { $loi = "Vui lòng nhập họ tên và tên đăng nhập."; }
elseif (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) { $loi = "Tên đăng nhập chỉ gồm chữ không dấu, số, dấu gạch dưới (3-50 ký tự)."; }
elseif (strlen($password) < 6) { $loi = "Mật khẩu tối thiểu 6 ký tự."; }
elseif ($password != $nhaplai) { $loi = "Mật khẩu nhập lại không khớp."; }
elseif ($email != "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $loi = "Email không hợp lệ."; }
else {
    $loi = $db->DangKy($username, $password, $hoten, $email);
    if ($loi == "") { $db->Dong(); header("Location: dangnhap.php?ok=1"); exit(); }
}
$db->Dong();
header("Location: dangky.php?loi=" . urlencode($loi));
exit();
?>
