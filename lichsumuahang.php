<?php
// ===== FILE: lichsumuahang.php =====
// TÊN LAYOUT: Lịch sử mua hàng
// CHỨC NĂNG: Lịch sử mua hàng của khách đang đăng nhập, xem chi tiết đơn và đi tới trang thanh toán VietQR
// Khởi động session để lưu thông tin đăng nhập và giỏ hàng
session_start();
// Nhúng file dbcon.php chứa class dbcon (kết nối MySQL bằng mysqli)
require_once "dbcon.php";
$db = new dbcon();
$db->KetNoi();
// Lấy danh sách loại sản phẩm (hiện ở cột trái)
$kqloai = $db->LayLoai();
// Mã loại đang chọn (để tô sáng ở cột trái), các trang cần thì gán lại bên dưới
$idloai_chon = 0;
if (!isset($_SESSION['id'])) { header("Location: dangnhap.php?tu=lichsumuahang"); exit(); }
$donhang = $db->LayDonHangCuaUser($_SESSION['id']);
$soDon = mysqli_num_rows($donhang);
// Xem chi tiết một đơn của chính mình
$xem = null; $kqct = null;
if (isset($_GET['xem'])) {
    $xem = $db->LayDonCuaUser((int)$_GET['xem'], $_SESSION['id']);
    if ($xem) { $kqct = $db->ChiTietDon($xem['id']); }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Lịch sử mua hàng - Champong 1982</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<!-- KHUNG CHỨA TOÀN TRANG (#container) -->
<div id="container">
  <!-- PHẦN ĐẦU TRANG (#header) -->
  <div id="header"><h1>CHAMPONG 1982</h1><p>Mì Tương Đen Truyền Thuyết</p></div>
  <!-- THANH MENU (#menu) -->
  <div id="menu"><ul>
    <li><a href="trangchu.php">Trang chủ</a></li><li><a href="danhmuc.php">Danh mục</a></li><li><a href="giohang.php">Giỏ hàng (<?php echo soluonggio(); ?>)</a></li>
    <?php if (isset($_SESSION['hoten'])) { ?>
<li class="phai"><a href="dangxuat.php">Thoát</a></li><li class="phai"><span>Chào, <?php echo h($_SESSION['hoten']); ?></span></li>
<li class="phai"><a href="lichsumuahang.php">Lịch sử mua hàng</a></li>
<?php if ($_SESSION['quyen'] == "admin") { ?><li class="phai"><a href="admin/trangchuquantri.php">Quản trị</a></li><?php } ?>
<?php } else { ?><li class="phai"><a href="dangky.php">Đăng ký</a></li><li class="phai"><a href="dangnhap.php">Đăng nhập</a></li><?php } ?>
  </ul></div>
  <!-- CỘT TRÁI (#left): danh sách loại sản phẩm lấy từ bảng loai_san_pham -->
  <div id="left"><h3>Danh mục</h3><ul>
<?php while ($row = mysqli_fetch_array($kqloai)) { ?><li<?php if ((int)$row['id'] == $idloai_chon) { echo ' class="dangchon"'; } ?>><a href="sanphamtheoloai.php?idloai=<?php echo (int)$row['id']; ?>"><?php echo h($row['ten']); ?></a></li><?php } ?></ul></div>
  <!-- CỘT NỘI DUNG (#right) -->
  <div id="right">
<h3 class="tieude">Lịch sử mua hàng</h3>
<?php if ($xem && isset($_GET['dat']) && $xem['phuong_thuc'] == "cod") { ?><p class="ok">Đặt hàng thành công! Đơn #CP-<?php echo (int)$xem['id']; ?> đang chờ cửa hàng xác nhận, bạn thanh toán bằng tiền mặt khi nhận hàng.</p><?php } ?>
<?php if ($xem && isset($_GET['ck'])) { ?><p class="ok">Đã ghi nhận bạn chuyển khoản cho đơn #CP-<?php echo (int)$xem['id']; ?>. Cửa hàng sẽ xác nhận và giao hàng cho bạn.</p><?php } ?>
<?php if ($xem) { ?>
<div class="khung"><h4>Đơn #CP-<?php echo (int)$xem['id']; ?> - <?php echo h($xem['trang_thai']); ?></h4>
<p>Người nhận: <?php echo h($xem['ten_nguoi_nhan']); ?> - <?php echo h($xem['sdt']); ?></p><p>Địa chỉ: <?php echo h($xem['dia_chi']); ?></p><p>Ghi chú: <?php echo h($xem['ghi_chu']); ?></p>
<table class="bang"><tr><th>Món</th><th>SL</th><th>Giá</th></tr>
<?php while ($row = mysqli_fetch_array($kqct)) { ?><tr><td><?php echo h($row['ten']); ?></td><td><?php echo (int)$row['so_luong']; ?></td><td><?php echo tien($row['gia']); ?></td></tr><?php } ?></table>
<p><b>Tổng: <?php echo tien($xem['tong']); ?></b> <a href="lichsumuahang.php">Đóng</a></p></div>
<?php } ?>
<?php if ($soDon == 0) { ?>
<p>Bạn chưa có đơn hàng nào. <a href="danhmuc.php">Xem thực đơn</a></p>
<?php } else { ?>
<table class="bang"><tr><th>Mã đơn</th><th>Ngày đặt</th><th>Thanh toán</th><th>Tổng tiền</th><th>Trạng thái</th><th>Thao tác</th></tr>
<?php while ($don = mysqli_fetch_array($donhang)) { ?>
<tr><td>#CP-<?php echo (int)$don['id']; ?></td><td><?php echo h($don['ngay']); ?></td><td><?php echo $don['phuong_thuc'] == "vietqr" ? "Chuyển khoản VietQR" : "Tiền mặt khi nhận hàng"; ?></td><td><?php echo tien($don['tong']); ?></td><td><?php echo h($don['trang_thai']); ?></td>
<td><a href="?xem=<?php echo (int)$don['id']; ?>">Chi tiết</a><?php if ($don['phuong_thuc'] == "vietqr" && $don['trang_thai'] == "Chờ thanh toán") { ?> | <a href="thanhtoan.php?madon=<?php echo (int)$don['id']; ?>">Thanh toán</a><?php } ?></td></tr>
<?php } ?>
</table>
<?php } ?>
  </div>
  <div class="clear"></div>
  <!-- CHÂN TRANG (#footer) -->
  <div id="footer">© 2026 Champong 1982 - Mì Tương Đen Truyền Thuyết - Nhóm 11</div>
</div>
</body>
</html>
<?php $db->Dong(); ?>
