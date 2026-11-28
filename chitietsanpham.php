<?php
// ===== FILE: chitietsanpham.php =====
// TÊN LAYOUT: Chi tiết sản phẩm
// CHỨC NĂNG: Chi tiết sản phẩm và form thêm vào giỏ hàng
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
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sp = $db->LayChiTiet($id);
// Nếu sản phẩm không tồn tại thì chuyển về trang danh mục
if (!$sp) { header("Location: danhmuc.php"); exit(); }
$idloai_chon = (int)$sp['idloai'];
// Lấy các món cùng loại để gợi ý
$kqlq = $db->LaySanPhamCungLoai($sp['idloai'], $id);
$solq = mysqli_num_rows($kqlq);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Chi tiết sản phẩm - Champong 1982</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<!-- KHUNG CHỨA TOÀN TRANG (#container) -->
<div id="container">
  <!-- PHẦN ĐẦU TRANG (#header) -->
  <div id="header"><h1>CHAMPONG 1982</h1><p>Mì Tương Đen Truyền Thuyết</p></div>
  <!-- THANH MENU (#menu) -->
  <div id="menu"><ul>
    <li><a href="trangchu.php">Trang chủ</a></li><li><a class="dangchon" href="danhmuc.php">Danh mục</a></li><li><a href="giohang.php">Giỏ hàng (<?php echo soluonggio(); ?>)</a></li>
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
<div class="chitiet"><img src="<?php echo h(anh($sp['hinh'])); ?>" alt="<?php echo h($sp['ten']); ?>" referrerpolicy="no-referrer">
<div class="thongtin"><p>Loại: <a href="sanphamtheoloai.php?idloai=<?php echo (int)$sp['idloai']; ?>"><?php echo h($sp['tenloai']); ?></a></p><h3><?php echo h($sp['ten']); ?></h3><p class="gia"><?php echo tien($sp['gia']); ?></p><p><?php echo h($sp['mo_ta']); ?></p>
<form method="post" action="xulygiohang.php"><input type="hidden" name="act" value="them"><input type="hidden" name="id" value="<?php echo (int)$sp['id']; ?>">
Số lượng: <input type="text" name="sl" value="1" size="3"> <input type="submit" value="Thêm vào giỏ hàng"></form></div></div>
<div class="clear"></div>
<?php if ($solq > 0) { ?>
<h3 class="tieude">Món cùng loại</h3>
<?php while ($row = mysqli_fetch_array($kqlq)) { echo the_sanpham($row); } ?>
<div class="clear"></div>
<?php } ?>
  </div>
  <div class="clear"></div>
  <!-- CHÂN TRANG (#footer) -->
  <div id="footer">© 2026 Champong 1982 - Mì Tương Đen Truyền Thuyết - Nhóm 11</div>
</div>
</body>
</html>
<?php $db->Dong(); ?>
