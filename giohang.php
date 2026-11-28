<?php
// ===== FILE: giohang.php =====
// TÊN LAYOUT: Giỏ hàng và thông tin giao nhận
// CHỨC NĂNG: Giỏ hàng: xem, cập nhật số lượng, xóa món và form thông tin giao nhận để đặt hàng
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
// Lấy giỏ hàng từ session (mảng: mã sản phẩm => số lượng) rồi lấy thông tin món từ CSDL
$giohang = (isset($_SESSION['giohang']) && is_array($_SESSION['giohang'])) ? $_SESSION['giohang'] : array();
$ds = $db->LayGioHang($giohang);
$tong = 0;
foreach ($ds as $r) { $tong = $tong + $r['thanhtien']; }
$loi = isset($_GET['loi']) ? $_GET['loi'] : "";
$tenmau = isset($_SESSION['hoten']) ? $_SESSION['hoten'] : "";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Giỏ hàng - Champong 1982</title>
<link rel="stylesheet" href="css/style.css">
<script src="js/giohang.js"></script>
</head>
<body>
<!-- KHUNG CHỨA TOÀN TRANG (#container) -->
<div id="container">
  <!-- PHẦN ĐẦU TRANG (#header) -->
  <div id="header"><h1>CHAMPONG 1982</h1><p>Mì Tương Đen Truyền Thuyết</p></div>
  <!-- THANH MENU (#menu) -->
  <div id="menu"><ul>
    <li><a href="trangchu.php">Trang chủ</a></li><li><a href="danhmuc.php">Danh mục</a></li><li><a class="dangchon" href="giohang.php">Giỏ hàng (<?php echo soluonggio(); ?>)</a></li>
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
<h3 class="tieude">Giỏ hàng</h3>
<?php if ($loi != "") { ?><p class="loi"><?php echo h($loi); ?></p><?php } ?>
<?php if (count($ds) == 0) { ?>
<p>Giỏ hàng đang trống. <a href="danhmuc.php">Xem thực đơn</a></p>
<?php } else { ?>
<form method="post" action="xulygiohang.php"><input type="hidden" name="act" value="capnhat">
<table class="bang"><tr><th>Món</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th><th>Xóa</th></tr>
<?php foreach ($ds as $row) { ?><tr><td><?php echo h($row['ten']); ?></td><td><?php echo tien($row['gia']); ?></td><td><input type="text" name="sl[<?php echo (int)$row['id']; ?>]" value="<?php echo (int)$row['sl']; ?>" size="3"></td><td><?php echo tien($row['thanhtien']); ?></td><td><a href="xulygiohang.php?act=xoa&amp;id=<?php echo (int)$row['id']; ?>">Xóa</a></td></tr><?php } ?>
<tr><td colspan="3"><b>Tổng cộng</b></td><td colspan="2"><b><?php echo tien($tong); ?></b></td></tr></table>
<input type="submit" value="Cập nhật giỏ hàng"></form>
<h3 class="tieude">Thông tin giao nhận</h3>
<?php if (!isset($_SESSION['id'])) { ?><p class="loi">Bạn cần <a href="dangnhap.php?tu=giohang">đăng nhập</a> để đặt hàng (giỏ hàng vẫn được giữ lại).</p><?php } ?>
<form method="post" action="xulygiohang.php" class="form"><input type="hidden" name="act" value="dathang">
<p>Họ tên người nhận: <input type="text" name="ten" value="<?php echo h($tenmau); ?>"></p><p>Số điện thoại: <input type="text" name="sdt"></p>
<p>Địa chỉ giao hàng: <input type="text" name="diachi" size="50"></p><p>Ghi chú: <textarea name="ghichu" rows="2"></textarea></p>
<p>Phương thức thanh toán: <input type="radio" name="phuongthuc" value="cod" checked> Tiền mặt khi nhận hàng <input type="radio" name="phuongthuc" value="vietqr"> Chuyển khoản VietQR (demo)</p>
<p><input type="submit" id="nutdat" value="Đặt hàng"></p></form>
<?php } ?>
  </div>
  <div class="clear"></div>
  <!-- CHÂN TRANG (#footer) -->
  <div id="footer">© 2026 Champong 1982 - Mì Tương Đen Truyền Thuyết - Nhóm 11</div>
</div>
</body>
</html>
<?php $db->Dong(); ?>
