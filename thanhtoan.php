<?php
// ===== FILE: thanhtoan.php =====
// TÊN LAYOUT: Thanh toán VietQR
// CHỨC NĂNG: Thanh toán VietQR (demo): hiện mã đơn, số tiền, khung QR mẫu và nút xác nhận đã chuyển khoản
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
$madon = isset($_GET['madon']) ? (int)$_GET['madon'] : 0;
// Lấy đơn hàng của đúng người dùng đang đăng nhập
$don = $db->LayDonCuaUser($madon, $_SESSION['id']);
// Không có đơn hợp lệ (hoặc không phải đơn VietQR) thì về lịch sử mua hàng
if (!$don || $don['phuong_thuc'] != "vietqr") { header("Location: lichsumuahang.php"); exit(); }
$kqct = $db->ChiTietDon($madon);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Thanh toán VietQR - Champong 1982</title>
<link rel="stylesheet" href="css/style.css">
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
<h3 class="tieude">Thanh toán VietQR (demo)</h3>
<p>Mã đơn: <b>#CP-<?php echo (int)$don['id']; ?></b> | Người nhận: <?php echo h($don['ten_nguoi_nhan']); ?> - <?php echo h($don['sdt']); ?></p><p>Địa chỉ giao hàng: <?php echo h($don['dia_chi']); ?></p>
<table class="bang"><tr><th>Món</th><th>SL</th><th>Giá</th></tr>
<?php while ($row = mysqli_fetch_array($kqct)) { ?><tr><td><?php echo h($row['ten']); ?></td><td><?php echo (int)$row['so_luong']; ?></td><td><?php echo tien($row['gia']); ?></td></tr><?php } ?>
<tr><td colspan="2"><b>Tổng cần thanh toán</b></td><td><b><?php echo tien($don['tong']); ?></b></td></tr></table>
<p class="loi">Đây chỉ là trang mô phỏng: tài khoản nhận tiền là tài khoản thử nghiệm, vui lòng không chuyển tiền thật.</p>
<div class="qr"><div class="anhqr"><img src="<?php echo h(link_qr($don['tong'], "CP" . (int)$don['id'])); ?>" alt="Mã VietQR đơn CP<?php echo (int)$don['id']; ?>"></div>
<div class="tk"><p>Ngân hàng: <?php echo h(QR_TEN_NGAN_HANG); ?></p><p>Số tài khoản: <?php echo h(QR_SO_TK); ?></p><p>Chủ tài khoản: <?php echo h(QR_TEN_TK); ?></p><p>Số tiền: <b><?php echo tien($don['tong']); ?></b></p><p>Nội dung chuyển khoản: <b>CP<?php echo (int)$don['id']; ?></b></p>
<p>Quét mã QR bằng ứng dụng ngân hàng, sau đó bấm nút "Tôi đã chuyển khoản" bên dưới. Nếu không thấy mã QR, hãy kiểm tra kết nối Internet.</p></div></div>
<div class="clear"></div>
<?php if ($don['trang_thai'] == "Chờ thanh toán") { ?>
<form method="post" action="xulythanhtoan.php"><input type="hidden" name="madon" value="<?php echo (int)$don['id']; ?>"><input type="submit" value="Tôi đã chuyển khoản"></form>
<?php } else { ?><p class="ok">Đơn hàng đang chờ cửa hàng xác nhận hoặc đã được cập nhật (trạng thái: <?php echo h($don['trang_thai']); ?>).</p><?php } ?>
<p><a href="lichsumuahang.php">Quay lại lịch sử mua hàng</a></p>
  </div>
  <div class="clear"></div>
  <!-- CHÂN TRANG (#footer) -->
  <div id="footer">© 2026 Champong 1982 - Mì Tương Đen Truyền Thuyết - Nhóm 11</div>
</div>
</body>
</html>
<?php $db->Dong(); ?>
