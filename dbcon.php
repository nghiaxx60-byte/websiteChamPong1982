<?php
// ===== FILE: dbcon.php =====
// Lớp kết nối cơ sở dữ liệu MySQL (mysqli) và các hàm dùng chung cho toàn website.
// Nếu máy bạn đặt mật khẩu MySQL hoặc port khác thì sửa ở phần "var" bên dưới.

// Hàm dùng chung: htmlspecialchars() rút gọn, tránh vỡ giao diện và lỗi XSS khi in dữ liệu ra trang
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
// Hàm dùng chung: định dạng tiền, ví dụ 79000 => 79.000đ
function tien($n) { return number_format((float)$n, 0, ',', '.') . 'đ'; }
// Hàm dùng chung: tổng số lượng món trong giỏ hàng (hiện trên menu)
function soluonggio() { return (isset($_SESSION['giohang']) && is_array($_SESSION['giohang'])) ? array_sum($_SESSION['giohang']) : 0; }
// Hàm dùng chung: đường dẫn tới css/style.css (trang trong thư mục admin thì thêm ../)
function duongdan_css() { return (basename(dirname($_SERVER['SCRIPT_NAME'])) == "admin") ? "../css/style.css" : "css/style.css"; }
// Tài khoản nhận tiền dùng để tạo mã VietQR ở trang thanh toán (tài khoản thử nghiệm, nhóm có thể sửa lại)
define('QR_NGAN_HANG', 'VCB');
define('QR_TEN_NGAN_HANG', 'Vietcombank');
define('QR_SO_TK', '0123456789');
define('QR_TEN_TK', 'CUA HANG CHAMPONG 1982');
// Hàm dùng chung: tạo link ảnh mã VietQR (dịch vụ img.vietqr.io) đã có sẵn số tiền và nội dung chuyển khoản
function link_qr($sotien, $noidung) {
    return "https://img.vietqr.io/image/" . QR_NGAN_HANG . "-" . QR_SO_TK . "-compact.png?amount=" . (int)$sotien
         . "&addInfo=" . rawurlencode($noidung) . "&accountName=" . rawurlencode(QR_TEN_TK);
}
// Ảnh thay thế khi món chưa có ảnh hoặc ảnh bị lỗi (hình xám có chữ)
define('ANH_TRONG', "data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22300%22 height=%22140%22%3E%3Crect width=%22300%22 height=%22140%22 fill=%22%23eeeeee%22/%3E%3Ctext x=%22150%22 y=%2275%22 fill=%22%23999999%22 font-size=%2216%22 text-anchor=%22middle%22%3EChua co anh%3C/text%3E%3C/svg%3E");
// Hàm dùng chung: tạo đường dẫn ảnh. Link http(s) giữ nguyên; đường dẫn nội bộ (hinh/abc.jpg) thì thêm $goc
// ($goc = "../" khi gọi từ thư mục admin để ảnh không bị lỗi đường dẫn)
function anh($hinh, $goc = "") {
    $hinh = trim((string)$hinh);
    if ($hinh == "") { return ANH_TRONG; }
    if (preg_match('#^(https?:)?//#i', $hinh) || strpos($hinh, 'data:') === 0) { return $hinh; }
    return $goc . ltrim($hinh, '/');
}
// Hàm dùng chung: tạo khung một sản phẩm (dùng ở trang chủ, sản phẩm theo loại, chi tiết)
function the_sanpham($row) {
    $id = (int)$row['id'];
    return '<div class="sp"><a href="chitietsanpham.php?id=' . $id . '"><img src="' . h(anh($row['hinh'])) . '" alt="' . h($row['ten']) . '" referrerpolicy="no-referrer"></a>'
         . '<h4><a href="chitietsanpham.php?id=' . $id . '">' . h($row['ten']) . '</a></h4><p class="gia">' . tien($row['gia']) . '</p></div>';
}

class dbcon {
    var $host = "localhost";
    var $user = "root";
    var $pass = "";
    var $dbname = "champong_db";
    var $port = 3306;
    var $conn;
    // Các trạng thái đơn hàng hợp lệ
    var $dstt = array("Chờ thanh toán", "Chờ xác nhận", "Đang giao", "Hoàn thành", "Đã hủy");

    // ===== Kết nối và hàm dùng chung =====
    function KetNoi() {
        // Tắt chế độ ném exception của PHP 8.1+ để tự báo lỗi dễ hiểu
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @mysqli_connect($this->host, $this->user, $this->pass, $this->dbname, $this->port);
        if (!$this->conn) {
            die("<link rel='stylesheet' href='" . duongdan_css() . "'><p class='loi-he-thong'><b>Không kết nối được cơ sở dữ liệu.</b><br>Lý do: " . h(mysqli_connect_error())
              . "<br>Kiểm tra: (1) đã bật MySQL trong XAMPP chưa, (2) đã import database <b>champong_db</b> chưa, (3) tài khoản/mật khẩu trong file dbcon.php.<br>Mở <a href='kiemtra.php'>kiemtra.php</a> để xem chi tiết.</p>");
        }
        mysqli_set_charset($this->conn, "utf8mb4");
        // Dùng giờ Việt Nam để cột ngày đặt hàng hiển thị đúng
        mysqli_query($this->conn, "SET time_zone = '+07:00'");
    }
    // Đóng kết nối: mysqli_close
    function Dong() { mysqli_close($this->conn); }
    // Làm sạch chuỗi trước khi ghép vào câu SQL
    function Lam($s) { return mysqli_real_escape_string($this->conn, (string)$s); }
    // Chạy câu truy vấn: mysqli_query. Lỗi SQL thì báo rõ để dễ sửa
    function Chay($sql) {
        $kq = mysqli_query($this->conn, $sql);
        if ($kq === false) { die("<link rel='stylesheet' href='" . duongdan_css() . "'><p class='loi-he-thong'><b>Lỗi truy vấn SQL:</b> " . h(mysqli_error($this->conn)) . "<br>Câu lệnh: " . h($sql) . "</p>"); }
        return $kq;
    }
    // Chạy truy vấn và lấy MỘT dòng kết quả (không có thì trả về null)
    function LayMotDong($sql) { $kq = $this->Chay($sql); return mysqli_fetch_array($kq); }
    // Đếm số dòng (SELECT COUNT)
    function DemDong($sql) { $r = $this->LayMotDong($sql); return $r ? (int)$r[0] : 0; }
    // Đếm số dòng của một bảng (chỉ cho phép các bảng của hệ thống)
    function Dem($bang) {
        $cho_phep = array("users", "loai_san_pham", "san_pham", "don_hang", "chi_tiet_don");
        if (!in_array($bang, $cho_phep)) { return 0; }
        return $this->DemDong("SELECT COUNT(*) FROM $bang");
    }

    // ===== Chức năng người dùng =====
    // Đăng nhập: trả về dòng user nếu đúng, ngược lại trả về null
    function XuLyDangNhap($u, $p) {
        $u = $this->Lam($u);
        $p = md5($p);
        return $this->LayMotDong("SELECT * FROM users WHERE username='$u' AND password='$p'");
    }
    // Đăng ký: trả về chuỗi rỗng nếu thành công, ngược lại trả về thông báo lỗi
    function DangKy($u, $p, $hoten, $email) {
        $u = $this->Lam($u); $hoten = $this->Lam($hoten); $email = $this->Lam($email);
        if ($this->DemDong("SELECT COUNT(*) FROM users WHERE username='$u'") > 0) { return "Tên đăng nhập đã tồn tại."; }
        $p = md5($p);
        $this->Chay("INSERT INTO users(username, password, hoten, email, quyen) VALUES('$u', '$p', '$hoten', '$email', 'user')");
        return "";
    }

    // ===== Danh mục và sản phẩm =====
    function LayLoai() { return $this->Chay("SELECT * FROM loai_san_pham ORDER BY id"); }
    // Lấy loại kèm số món (JOIN + GROUP BY)
    function LayLoaiCoSoLuong() {
        return $this->Chay("SELECT l.id, l.ten, COUNT(s.id) AS sl FROM loai_san_pham l LEFT JOIN san_pham s ON s.idloai = l.id GROUP BY l.id, l.ten ORDER BY l.id");
    }
    function LayLoaiTheoId($id) { $id = (int)$id; return $this->LayMotDong("SELECT * FROM loai_san_pham WHERE id=$id"); }
    function LaySanPhamMoi($n) { $n = (int)$n; return $this->Chay("SELECT * FROM san_pham ORDER BY id DESC LIMIT $n"); }
    function LaySanPhamTheoLoai($idloai, $q) {
        $idloai = (int)$idloai; $q = $this->Lam($q);
        return $this->Chay("SELECT * FROM san_pham WHERE idloai=$idloai AND ten LIKE '%$q%' ORDER BY id");
    }
    // Chi tiết sản phẩm (JOIN để lấy tên loại)
    function LayChiTiet($id) {
        $id = (int)$id;
        return $this->LayMotDong("SELECT s.*, l.ten AS tenloai FROM san_pham s JOIN loai_san_pham l ON l.id = s.idloai WHERE s.id=$id");
    }
    function LaySanPhamCungLoai($idloai, $id) {
        $idloai = (int)$idloai; $id = (int)$id;
        return $this->Chay("SELECT * FROM san_pham WHERE idloai=$idloai AND id<>$id ORDER BY id LIMIT 3");
    }

    // ===== Giỏ hàng và đặt hàng =====
    // $giohang là mảng (id sản phẩm => số lượng), trả về mảng các dòng có thêm sl, thanhtien
    function LayGioHang($giohang) {
        $ds = array();
        foreach ($giohang as $id => $sl) {
            $r = $this->LayMotDong("SELECT * FROM san_pham WHERE id=" . (int)$id);
            if ($r) { $sl = (int)$sl; $r['sl'] = $sl; $r['thanhtien'] = $r['gia'] * $sl; $ds[] = $r; }
        }
        return $ds;
    }
    // Đặt hàng: lưu bảng don_hang và chi_tiet_don (trong một transaction), trả về mã đơn
    function DatHang($iduser, $ten, $sdt, $dc, $ghichu, $ds, $tong, $pt) {
        $iduser = (int)$iduser; $tong = (int)$tong;
        $ten = $this->Lam($ten); $sdt = $this->Lam($sdt); $dc = $this->Lam($dc); $ghichu = $this->Lam($ghichu);
        // VietQR thì đơn ở trạng thái "Chờ thanh toán", tiền mặt thì "Chờ xác nhận"
        $tt = "Chờ xác nhận";
        if ($pt == "vietqr") { $tt = "Chờ thanh toán"; } else { $pt = "cod"; }
        mysqli_begin_transaction($this->conn);
        $this->Chay("INSERT INTO don_hang(iduser, ten_nguoi_nhan, sdt, dia_chi, ghi_chu, tong, phuong_thuc, trang_thai) VALUES($iduser, '$ten', '$sdt', '$dc', '$ghichu', $tong, '$pt', '$tt')");
        $iddon = mysqli_insert_id($this->conn);
        foreach ($ds as $r) {
            $this->Chay("INSERT INTO chi_tiet_don(iddon, idsp, so_luong, gia) VALUES($iddon, " . (int)$r['id'] . ", " . (int)$r['sl'] . ", " . (int)$r['gia'] . ")");
        }
        mysqli_commit($this->conn);
        return $iddon;
    }

    // ===== Đơn hàng của khách và thanh toán VietQR (demo) =====
    // Lấy đơn của đúng người dùng đang đăng nhập (không xem được đơn của người khác)
    function LayDonCuaUser($id, $iduser) {
        $id = (int)$id; $iduser = (int)$iduser;
        return $this->LayMotDong("SELECT * FROM don_hang WHERE id=$id AND iduser=$iduser");
    }
    function LayDonHangCuaUser($iduser) {
        $iduser = (int)$iduser;
        return $this->Chay("SELECT * FROM don_hang WHERE iduser=$iduser ORDER BY ngay DESC, id DESC");
    }
    // Khách bấm "Tôi đã chuyển khoản": đổi trạng thái từ "Chờ thanh toán" sang "Chờ xác nhận"
    function XacNhanChuyenKhoan($id, $iduser) {
        $id = (int)$id; $iduser = (int)$iduser;
        $this->Chay("UPDATE don_hang SET trang_thai='Chờ xác nhận' WHERE id=$id AND iduser=$iduser AND trang_thai='Chờ thanh toán'");
    }

    // ===== Quản trị: loại sản phẩm =====
    function TimLoai($q) { $q = $this->Lam($q); return $this->Chay("SELECT * FROM loai_san_pham WHERE ten LIKE '%$q%' ORDER BY id"); }
    function ThemLoai($ten) { $ten = $this->Lam($ten); $this->Chay("INSERT INTO loai_san_pham(ten) VALUES('$ten')"); }
    function SuaLoai($id, $ten) { $id = (int)$id; $ten = $this->Lam($ten); $this->Chay("UPDATE loai_san_pham SET ten='$ten' WHERE id=$id"); }
    // Không xóa nếu loại còn sản phẩm
    function XoaLoai($id) {
        $id = (int)$id;
        $c = $this->DemDong("SELECT COUNT(*) FROM san_pham WHERE idloai=$id");
        if ($c > 0) { return "Không xóa được: loại này còn $c sản phẩm."; }
        $this->Chay("DELETE FROM loai_san_pham WHERE id=$id");
        return "";
    }

    // ===== Quản trị: sản phẩm =====
    function TimSanPham($q, $idloai) {
        $q = $this->Lam($q); $idloai = (int)$idloai;
        $sql = "SELECT s.*, l.ten AS tenloai FROM san_pham s JOIN loai_san_pham l ON l.id = s.idloai WHERE s.ten LIKE '%$q%'";
        if ($idloai > 0) { $sql = $sql . " AND s.idloai=$idloai"; }
        return $this->Chay($sql . " ORDER BY s.id");
    }
    function ThemSanPham($idloai, $ten, $gia, $mota, $hinh) {
        $idloai = (int)$idloai; $gia = (int)$gia;
        $ten = $this->Lam($ten); $mota = $this->Lam($mota); $hinh = $this->Lam($hinh);
        $this->Chay("INSERT INTO san_pham(idloai, ten, gia, mo_ta, hinh) VALUES($idloai, '$ten', $gia, '$mota', '$hinh')");
    }
    function SuaSanPham($id, $idloai, $ten, $gia, $mota, $hinh) {
        $id = (int)$id; $idloai = (int)$idloai; $gia = (int)$gia;
        $ten = $this->Lam($ten); $mota = $this->Lam($mota); $hinh = $this->Lam($hinh);
        $this->Chay("UPDATE san_pham SET idloai=$idloai, ten='$ten', gia=$gia, mo_ta='$mota', hinh='$hinh' WHERE id=$id");
    }
    // Không xóa nếu sản phẩm đã nằm trong đơn hàng
    function XoaSanPham($id) {
        $id = (int)$id;
        if ($this->DemDong("SELECT COUNT(*) FROM chi_tiet_don WHERE idsp=$id") > 0) { return "Không xóa được: sản phẩm đã nằm trong đơn hàng."; }
        $this->Chay("DELETE FROM san_pham WHERE id=$id");
        return "";
    }

    // ===== Quản trị: đơn hàng =====
    function DonMoiNhat($n) {
        $n = (int)$n;
        return $this->Chay("SELECT d.*, u.hoten FROM don_hang d JOIN users u ON u.id = d.iduser ORDER BY d.id DESC LIMIT $n");
    }
    // Tìm theo tên người nhận, tên khách hoặc mã đơn (gõ 3 hoặc CP-3 đều được)
    function TimDonHang($q) {
        $q = $this->Lam($q);
        $so = (int)preg_replace('/[^0-9]/', '', $q);
        $dk = "d.ten_nguoi_nhan LIKE '%$q%' OR u.hoten LIKE '%$q%'";
        if ($so > 0) { $dk = $dk . " OR d.id=$so"; }
        return $this->Chay("SELECT d.*, u.hoten FROM don_hang d JOIN users u ON u.id = d.iduser WHERE $dk ORDER BY d.id DESC");
    }
    function LayDon($id) { $id = (int)$id; return $this->LayMotDong("SELECT d.*, u.hoten FROM don_hang d JOIN users u ON u.id = d.iduser WHERE d.id=$id"); }
    // Lấy các món của một đơn (JOIN san_pham)
    function ChiTietDon($id) { $id = (int)$id; return $this->Chay("SELECT c.*, s.ten FROM chi_tiet_don c JOIN san_pham s ON s.id = c.idsp WHERE c.iddon=$id ORDER BY c.id"); }
    // Đổi trạng thái (chỉ nhận các trạng thái hợp lệ)
    function CapNhatTrangThai($id, $tt) {
        $id = (int)$id;
        if (!in_array($tt, $this->dstt)) { return; }
        $tt = $this->Lam($tt);
        $this->Chay("UPDATE don_hang SET trang_thai='$tt' WHERE id=$id");
    }
    // Xóa đơn và chi tiết đơn
    function XoaDon($id) { $id = (int)$id; $this->Chay("DELETE FROM chi_tiet_don WHERE iddon=$id"); $this->Chay("DELETE FROM don_hang WHERE id=$id"); }
    // Tổng doanh thu (SUM), không tính đơn đã hủy
    function DoanhThu() { $r = $this->LayMotDong("SELECT COALESCE(SUM(tong), 0) FROM don_hang WHERE trang_thai<>'Đã hủy'"); return $r ? $r[0] : 0; }

    // ===== Quản trị: người dùng =====
    function TimNguoiDung($q) { $q = $this->Lam($q); return $this->Chay("SELECT * FROM users WHERE username LIKE '%$q%' OR hoten LIKE '%$q%' ORDER BY id"); }
    function LayNguoiDung($id) { $id = (int)$id; return $this->LayMotDong("SELECT * FROM users WHERE id=$id"); }
    // Thêm: kiểm tra trùng tên đăng nhập, mật khẩu md5
    function ThemNguoiDung($u, $p, $hoten, $email, $quyen) {
        if ($quyen != "admin") { $quyen = "user"; }
        $u = $this->Lam($u); $hoten = $this->Lam($hoten); $email = $this->Lam($email);
        if ($this->DemDong("SELECT COUNT(*) FROM users WHERE username='$u'") > 0) { return "Tên đăng nhập đã tồn tại."; }
        $p = md5($p);
        $this->Chay("INSERT INTO users(username, password, hoten, email, quyen) VALUES('$u', '$p', '$hoten', '$email', '$quyen')");
        return "";
    }
    // Sửa: chỉ đổi mật khẩu khi có nhập mới
    function SuaNguoiDung($id, $hoten, $email, $quyen, $p) {
        $id = (int)$id; $hoten = $this->Lam($hoten); $email = $this->Lam($email);
        if ($quyen != "admin") { $quyen = "user"; }
        $this->Chay("UPDATE users SET hoten='$hoten', email='$email', quyen='$quyen' WHERE id=$id");
        if ($p != "") { $this->Chay("UPDATE users SET password='" . md5($p) . "' WHERE id=$id"); }
    }
    // Không xóa chính mình hoặc người đã có đơn
    function XoaNguoiDung($id, $idhientai) {
        $id = (int)$id;
        if ($id == (int)$idhientai) { return "Không thể xóa tài khoản đang đăng nhập."; }
        if ($this->DemDong("SELECT COUNT(*) FROM don_hang WHERE iduser=$id") > 0) { return "Không xóa được: người dùng đã có đơn hàng."; }
        $this->Chay("DELETE FROM users WHERE id=$id");
        return "";
    }
}
?>
