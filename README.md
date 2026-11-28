# Champong 1982 - Website bán mì (PHP + MySQLi)

## Cách chạy (XAMPP)
1. Chép **cả thư mục `champong`** vào `C:\xampp\htdocs\` (xóa hết file cũ của bản trước để khỏi lẫn).
2. Mở XAMPP, bấm **Start** cho **Apache** và **MySQL**.
3. Vào http://localhost/phpmyadmin, chọn database `champong_db` (đã import file `champong_db.sql`).
4. Mở http://localhost/champong/ — nếu có lỗi, mở http://localhost/champong/kiemtra.php để xem lỗi ở đâu.

Tài khoản mẫu: `admin / admin123` (quản trị), `khach / 123456` (khách hàng).

### Mở bằng Visual Studio Code
- Mở thư mục `champong` bằng VS Code (File > Open Folder), mở Terminal và chạy:
  `C:\xampp\php\php.exe -S localhost:8000`
  rồi vào http://localhost:8000/ (vẫn phải bật **MySQL** trong XAMPP).
- Không mở bằng Live Server / bấm đúp file .php: PHP sẽ không chạy, trang sẽ trắng hoặc hiện mã.

## Cấu trúc
```
champong/
  html/            <- BẢN HTML TĨNH (dữ liệu mẫu) của mọi layout, mở html/index.html để xem danh sách
    admin/         <- layout các trang quản trị (5 trang)
  html/            <- BẢN HTML TĨNH (chỉ xem layout, dữ liệu mẫu): trangchu.html ... và html/admin/*.html
  index.php, trangchu.php, danhmuc.php, sanphamtheoloai.php, chitietsanpham.php
  giohang.php (xử lý: xulygiohang.php)
  thanhtoan.php (xử lý: xulythanhtoan.php), lichsumuahang.php
  dangky.php (xulydangky.php), dangnhap.php (xulydangnhap.php), dangxuat.php
  dbcon.php        <- kết nối MySQL + toàn bộ hàm xử lý dữ liệu (class dbcon)
  kiemtra.php      <- trang kiểm tra môi trường (xóa khi nộp bài)
  css/style.css    <- giao diện dùng chung (layout cũ) - DÙNG CHUNG cho cả bản .php và bản .html
  html/            <- BẢN HTML TĨNH (dữ liệu mẫu, chỉ để xem layout): trangchu, danhmuc, sanphamtheoloai,
                      chitietsanpham, giohang, thanhtoan, lichsumuahang, dangky, dangnhap
  html/admin/      <- BẢN HTML TĨNH trang quản trị: trangchuquantri, quanlyloai, quanlysanpham, quanlydonhang, quanlynguoidung
  hinh/            <- ảnh lưu trên máy (nếu có)
  admin/           <- trangchuquantri, quanlyloai, quanlysanpham, quanlydonhang, quanlynguoidung
```
Nếu MySQL của bạn có mật khẩu hoặc port khác 3306 thì sửa ở đầu class `dbcon` trong `dbcon.php`.

## Đã sửa so với bản cũ
- Gộp về **một** lớp kết nối `dbcon.php` và **một** file CSS `css/style.css` (trước đó lẫn `ket-noi-co-so-du-lieu.php`/`dbcon.php` và `giao-dien.css`/`style.css`, và các file có hậu tố `_1`) — đây là nguyên nhân dễ gây lỗi khi bấm "Xem thực đơn", Danh mục, Giỏ hàng, Quản trị.
- Trang quản trị dùng đúng đường dẫn `../` (dbcon, css, ảnh, link) nên không còn lỗi khi nằm trong thư mục `admin/`.
- Báo lỗi dễ hiểu khi không kết nối được MySQL hoặc câu SQL sai (PHP 8 không còn văng lỗi khó đọc).
- Đặt hàng dùng transaction; tổng tiền tính lại từ giá trong CSDL; số lượng tối đa 99/món; kiểm tra số điện thoại, địa chỉ.
- Giỏ hàng trống hiện thông báo; chưa đăng nhập vẫn giữ giỏ khi chuyển sang đăng nhập.
- Ảnh lỗi/thiếu hiện khung xám thay vì ô trống; escape toàn bộ dữ liệu in ra (chống lỗi vỡ giao diện/XSS).
- Admin: không tự xóa/tự hạ quyền chính mình, chỉ nhận trạng thái đơn hợp lệ, tìm đơn bằng `3` hoặc `CP-3`, có nút "Hủy sửa".
- Thêm trang "Lịch sử mua hàng" (khách xem lại đơn, bấm Thanh toán cho đơn VietQR đang chờ).

## Trang quản trị làm việc với những bảng nào (database không thiếu gì)
Quản trị viên là một dòng trong bảng `users` có `quyen = 'admin'` (admin / admin123), nên không cần bảng riêng.
Đăng nhập admin sẽ có nút **Quản trị** trên menu trang chủ, hoặc vào thẳng http://localhost/champong/admin/trangchuquantri.php

| Trang (admin/) | Bảng | Chức năng |
|---|---|---|
| trangchuquantri.php | 4 bảng + don_hang JOIN users | Thống kê, doanh thu, 5 đơn mới nhất |
| quanlyloai.php | loai_san_pham | Xem, thêm, sửa, xóa, tìm kiếm |
| quanlysanpham.php | san_pham JOIN loai_san_pham | Xem, thêm, sửa, xóa, tìm kiếm, lọc theo loại |
| quanlydonhang.php | don_hang, chi_tiet_don | Xem, chi tiết, đổi trạng thái, xóa, tìm kiếm (đơn do khách đặt qua giỏ hàng) |
| quanlynguoidung.php | users | Xem, thêm, sửa, đổi quyền, xóa, tìm kiếm |

## Bản HTML tĩnh và bản PHP
- `html/*.html`: layout + dữ liệu mẫu giống database, mở trực tiếp bằng VS Code/Live Server. Nút gửi form chỉ chuyển trang giả lập (trang admin tĩnh sẽ nhắc "chỉ để xem layout").
- `*.php` và `admin/*.php`: cùng layout nhưng đọc/ghi MySQL bằng mysqli — thêm/sửa/xóa thật. Bắt buộc chạy qua XAMPP (localhost).

## Phân biệt bản .php và bản .html
| | Bản PHP (chạy thật) | Bản HTML tĩnh |
|---|---|---|
| Mở bằng | `http://localhost/champong/trangchu.php` | `http://localhost/champong/html/trangchu.html` |
| Dữ liệu | Đọc từ MySQL, thêm/sửa/xóa được | Dữ liệu mẫu cố định, chỉ để xem layout |
| Trang quản trị | `.../champong/admin/trangchuquantri.php` (phải đăng nhập admin) | `.../champong/html/admin/trangchuquantri.html` |
Muốn dùng chức năng quản trị: vào `dangnhap.php`, đăng nhập `admin / admin123`, bấm **Quản trị** trên menu.

## Chức năng quản trị và bảng dữ liệu
Không có bảng `admin` riêng: quản trị viên là một dòng trong bảng `users` có `quyen = 'admin'`.
| Trang quản trị (admin/) | Thêm | Sửa | Xóa | Tìm kiếm | Bảng dùng |
|---|---|---|---|---|---|
| quanlyloai.php | có | có | có (chặn nếu còn món) | có | loai_san_pham |
| quanlysanpham.php | có | có | có (chặn nếu đã có trong đơn) | có + lọc theo loại | san_pham, loai_san_pham |
| quanlydonhang.php | (khách đặt) | đổi trạng thái | có | có | don_hang, chi_tiet_don |
| quanlynguoidung.php | có | có (đổi quyền, mật khẩu) | có (chặn chính mình/người đã có đơn) | có | users |
| trangchuquantri.php | thống kê + 5 đơn mới nhất | | | | cả 5 bảng |

## HTML tĩnh và PHP khác nhau thế nào
- `html/*.html` và `html/admin/*.html`: chỉ là **bản mẫu layout** với dữ liệu viết sẵn (11 sản phẩm, 5 loại, 6 đơn...), mở bằng Live Server được, **không** nối database và nút thêm/sửa/xóa không lưu gì.
- File `.php` cùng tên (gốc và `admin/`): bản chạy thật, đọc/ghi database `champong_db` bằng mysqli.
- Cả hai dùng chung `css/style.css`.

## Trang quản trị (PHP)
Không cần bảng riêng cho admin: admin là một dòng trong bảng `users` có `quyen = 'admin'` (`admin / admin123`).
Đăng nhập admin sẽ tự chuyển vào `admin/trangchuquantri.php`, từ đó:
Loại sản phẩm -> bảng `loai_san_pham`; Sản phẩm -> `san_pham`; Đơn hàng -> `don_hang` + `chi_tiet_don`; Người dùng -> `users` (thêm / sửa / xóa / tìm kiếm).
Với dữ liệu mẫu, trang chủ quản trị phải hiện: 5 loại, 11 sản phẩm, 6 đơn, 6 người dùng, doanh thu 971.000đ.

## Luồng đặt hàng và thanh toán
- Giỏ hàng -> chọn **Tiền mặt** -> bấm Đặt hàng -> chuyển sang **lichsumuahang.php** (mở sẵn chi tiết đơn, trạng thái "Chờ xác nhận", có thông báo đặt hàng thành công).
- Giỏ hàng -> chọn **VietQR** -> bấm "Đặt hàng và hiện mã QR thanh toán" -> chuyển sang **thanhtoan.php** (hiện ảnh mã QR có sẵn số tiền và nội dung CP<mã đơn>) -> bấm "Tôi đã chuyển khoản" -> chuyển sang **lichsumuahang.php** (chi tiết đơn, trạng thái "Chờ xác nhận").
- Ảnh QR lấy từ dịch vụ img.vietqr.io nên máy phải có Internet. Tài khoản nhận tiền sửa ở đầu file `dbcon.php` (QR_NGAN_HANG, QR_SO_TK, QR_TEN_TK). Mặc định là tài khoản thử nghiệm, không chuyển tiền thật.

## Tách CSS và JS
Không viết CSS hay JS trực tiếp trong file .php/.html:
- `css/style.css` dùng chung, `css/kiemtra.css` riêng cho kiemtra.php.
- `js/admin.js` (hỏi xác nhận trước khi xóa), `js/giohang.js` (đổi chữ nút đặt hàng theo phương thức thanh toán).
