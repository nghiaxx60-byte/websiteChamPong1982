<?php
// ===== FILE: kiemtra.php ===== Trang kiểm tra môi trường (xóa file này khi nộp bài)
require_once "dbcon.php";
$db = new dbcon();
mysqli_report(MYSQLI_REPORT_OFF);
function dong($ten, $ok, $ghichu) { echo "<tr><td>" . h($ten) . "</td><td class='" . ($ok ? "ok" : "loi") . "'>" . ($ok ? "OK" : "LỖI") . "</td><td>" . $ghichu . "</td></tr>"; }
?><!DOCTYPE html><html lang="vi"><head><meta charset="utf-8"><title>Kiểm tra hệ thống</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/kiemtra.css">
</head><body>
<h2>Kiểm tra hệ thống Champong 1982</h2><table><tr><th>Mục</th><th>Kết quả</th><th>Ghi chú</th></tr>
<?php
dong("Phiên bản PHP", true, PHP_VERSION);
dong("Thư viện mysqli", function_exists('mysqli_connect'), function_exists('mysqli_connect') ? "Đã bật" : "Chưa bật: bật extension=mysqli trong php.ini");
$conn = function_exists('mysqli_connect') ? @mysqli_connect($db->host, $db->user, $db->pass, $db->dbname, $db->port) : false;
dong("Kết nối MySQL (" . $db->host . ":" . $db->port . ", database " . $db->dbname . ")", (bool)$conn, $conn ? "Kết nối được" : h(mysqli_connect_error()) . "<br>Bật MySQL trong XAMPP và import database champong_db");
if ($conn) {
    foreach (array("users", "loai_san_pham", "san_pham", "don_hang", "chi_tiet_don") as $b) {
        $kq = @mysqli_query($conn, "SELECT COUNT(*) FROM $b");
        if ($kq) { $r = mysqli_fetch_array($kq); dong("Bảng $b", true, $r[0] . " dòng"); }
        else { dong("Bảng $b", false, "Không có bảng này: " . h(mysqli_error($conn))); }
    }
    $kq = @mysqli_query($conn, "SELECT username, quyen FROM users WHERE username='admin'");
    $r = $kq ? mysqli_fetch_array($kq) : null;
    dong("Tài khoản admin", (bool)$r, $r ? "Có (quyền: " . h($r['quyen']) . "). Mật khẩu mẫu: admin123" : "Chưa có tài khoản admin");
}
dong("Thư mục css/style.css", file_exists(__DIR__ . "/css/style.css"), "Tệp giao diện dùng chung");
dong("Thư mục admin/", is_dir(__DIR__ . "/admin"), "Các trang quản trị");
?></table><p><a href="trangchu.php">Về trang chủ</a></p></body></html>
