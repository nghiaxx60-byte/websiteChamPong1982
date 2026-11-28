<?php
// ===== FILE: xulygiohang.php =====
// CHỨC NĂNG: Xử lý giỏ hàng bằng session: thêm, cập nhật, xóa món và đặt hàng
session_start();
require_once "dbcon.php";
$db = new dbcon();
$db->KetNoi();
// Nhận hành động cần làm (them, capnhat, xoa, dathang)
$act = isset($_POST['act']) ? $_POST['act'] : (isset($_GET['act']) ? $_GET['act'] : "");
// Nếu chưa có giỏ hàng thì tạo mảng rỗng
if (!isset($_SESSION['giohang']) || !is_array($_SESSION['giohang'])) { $_SESSION['giohang'] = array(); }

// THÊM MÓN: tăng số lượng nếu món đã có, ngược lại thêm mới (tối đa 99 mỗi món)
if ($act == "them") {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $sl = isset($_POST['sl']) ? (int)$_POST['sl'] : 1;
    if ($sl < 1) { $sl = 1; }
    if ($id > 0 && $db->LayChiTiet($id)) {
        $cu = isset($_SESSION['giohang'][$id]) ? $_SESSION['giohang'][$id] : 0;
        $_SESSION['giohang'][$id] = min(99, $cu + $sl);
    }
    header("Location: giohang.php");
}
// CẬP NHẬT SỐ LƯỢNG: số lượng bằng 0 thì xóa món khỏi giỏ
elseif ($act == "capnhat") {
    if (isset($_POST['sl']) && is_array($_POST['sl'])) {
        foreach ($_POST['sl'] as $id => $sl) {
            $id = (int)$id; $sl = (int)$sl;
            if (!isset($_SESSION['giohang'][$id])) { continue; }
            if ($sl <= 0) { unset($_SESSION['giohang'][$id]); }
            else { $_SESSION['giohang'][$id] = min(99, $sl); }
        }
    }
    header("Location: giohang.php");
}
// XÓA MÓN khỏi giỏ hàng
elseif ($act == "xoa") {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    unset($_SESSION['giohang'][$id]);
    header("Location: giohang.php");
}
// ĐẶT HÀNG: phải đăng nhập, kiểm tra thông tin giao nhận rồi lưu đơn hàng
elseif ($act == "dathang") {
    if (!isset($_SESSION['id'])) { header("Location: dangnhap.php?tu=giohang"); exit(); }
    $ten = isset($_POST['ten']) ? trim($_POST['ten']) : "";
    $sdt = isset($_POST['sdt']) ? trim($_POST['sdt']) : "";
    $dc = isset($_POST['diachi']) ? trim($_POST['diachi']) : "";
    $ghichu = isset($_POST['ghichu']) ? trim($_POST['ghichu']) : "";
    $pt = (isset($_POST['phuongthuc']) && $_POST['phuongthuc'] == "vietqr") ? "vietqr" : "cod";
    // Lấy thông tin các món trong giỏ từ CSDL và tính tổng tiền
    $ds = $db->LayGioHang($_SESSION['giohang']);
    $tong = 0;
    foreach ($ds as $r) { $tong = $tong + $r['thanhtien']; }
    if (count($ds) == 0) { header("Location: giohang.php"); }
    // Thông tin giao nhận chưa hợp lệ: quay lại giỏ hàng kèm thông báo lỗi
    elseif ($ten == "" || !preg_match('/^0[0-9]{9}$/', $sdt) || strlen($dc) < 8) {
        header("Location: giohang.php?loi=" . urlencode("Vui lòng nhập họ tên, số điện thoại 10 số (bắt đầu bằng 0) và địa chỉ giao hàng."));
    } else {
        $iddon = $db->DatHang($_SESSION['id'], $ten, $sdt, $dc, $ghichu, $ds, $tong, $pt);
        // Đặt hàng xong thì làm rỗng giỏ hàng
        $_SESSION['giohang'] = array();
        // VietQR thì sang trang thanh toán, tiền mặt thì báo thành công ngay tại giỏ hàng
        if ($pt == "vietqr") { header("Location: thanhtoan.php?madon=" . $iddon); }
        else { header("Location: lichsumuahang.php?xem=" . $iddon . "&dat=1"); }
    }
}
else { header("Location: giohang.php"); }
$db->Dong();
exit();
?>
