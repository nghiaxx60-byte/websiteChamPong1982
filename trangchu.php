<?php
// ===== FILE: trangchu.php =====
// TÊN LAYOUT: Trang chủ
// CHỨC NĂNG: Trang chủ site người dùng: banner, danh mục và 6 món mới nhất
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
$kqmoi = $db->LaySanPhamMoi(6);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Trang chủ - Champong 1982</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<!-- KHUNG CHỨA TOÀN TRANG (#container) -->
<div id="container">
  <!-- PHẦN ĐẦU TRANG (#header) -->
  <div id="header"><h1>CHAMPONG 1982</h1><p>Mì Tương Đen Truyền Thuyết</p></div>
  <!-- THANH MENU (#menu) -->
  <div id="menu"><ul>
    <li><a class="dangchon" href="trangchu.php">Trang chủ</a></li><li><a href="danhmuc.php">Danh mục</a></li><li><a href="giohang.php">Giỏ hàng (<?php echo soluonggio(); ?>)</a></li>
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
<div class="banner"><h2>Mì Tương Đen Truyền Thuyết 1982</h2><p>Hương vị Hàn Quốc chuẩn gốc, giao tận nơi.</p><a class="nut" href="danhmuc.php">Xem thực đơn</a></div>
<h3 class="tieude">Món mới</h3>
<?php while ($row = mysqli_fetch_array($kqmoi)) { echo the_sanpham($row); } ?>
<div class="clear"></div>
  </div>
  <div class="clear"></div>
  <!-- CHÂN TRANG (#footer) -->
  <div id="footer">© 2026 Champong 1982 - Mì Tương Đen Truyền Thuyết - Nhóm 11</div>
</div>
</body>
</html>
<?php $db->Dong(); ?>
