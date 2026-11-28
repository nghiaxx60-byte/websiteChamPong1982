<?php
// ===== FILE: sanphamtheoloai.php =====
// TÊN LAYOUT: Sản phẩm theo loại
// CHỨC NĂNG: Sản phẩm theo loại (nhận idloai từ đường dẫn) và tìm kiếm theo tên món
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
// Nhận mã loại và từ khóa tìm kiếm từ đường dẫn bằng $_GET
$idloai = isset($_GET['idloai']) ? (int)$_GET['idloai'] : 0;
$q = isset($_GET['q']) ? trim($_GET['q']) : "";
$loai = $db->LayLoaiTheoId($idloai);
// Nếu loại không tồn tại thì chuyển về trang danh mục
if (!$loai) { header("Location: danhmuc.php"); exit(); }
$idloai_chon = $idloai;
$kq = $db->LaySanPhamTheoLoai($idloai, $q);
$soluong = mysqli_num_rows($kq);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Sản phẩm theo loại - Champong 1982</title>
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
<h3 class="tieude"><?php echo h($loai['ten']); ?></h3>
<form method="get" action="sanphamtheoloai.php" class="timkiem"><input type="hidden" name="idloai" value="<?php echo $idloai; ?>"><input type="text" name="q" value="<?php echo h($q); ?>" placeholder="Tìm món..."> <input type="submit" value="Tìm kiếm"></form>
<?php if ($soluong == 0) { ?><p>Không có món nào phù hợp.</p><?php } ?>
<?php while ($row = mysqli_fetch_array($kq)) { echo the_sanpham($row); } ?>
<div class="clear"></div>
  </div>
  <div class="clear"></div>
  <!-- CHÂN TRANG (#footer) -->
  <div id="footer">© 2026 Champong 1982 - Mì Tương Đen Truyền Thuyết - Nhóm 11</div>
</div>
</body>
</html>
<?php $db->Dong(); ?>
