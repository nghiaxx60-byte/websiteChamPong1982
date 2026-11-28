-- tao_admin.sql: tạo hoặc sửa tài khoản quản trị trong database champong_db
-- Cách chạy: phpMyAdmin -> chọn database champong_db -> tab SQL -> dán toàn bộ file này -> Thực hiện.
-- Chạy nhiều lần vẫn an toàn (có tài khoản admin rồi thì chỉ đặt lại mật khẩu và quyền).
-- Sau khi chạy: đăng nhập admin / admin123 tại dangnhap.php, hệ thống tự chuyển vào trang quản trị.

USE champong_db;

-- 1) Bảng users của bản cũ có thể chưa có cột quyen thì thêm vào (có rồi thì bỏ qua)
ALTER TABLE users ADD COLUMN IF NOT EXISTS quyen varchar(10) NOT NULL DEFAULT 'user';

-- 2) Nếu đã có tài khoản admin thì đặt lại mật khẩu admin123 và quyền admin
UPDATE users SET password = MD5('admin123'), quyen = 'admin' WHERE username = 'admin';

-- 3) Nếu chưa có tài khoản admin thì thêm mới
INSERT INTO users (username, password, hoten, email, quyen)
SELECT 'admin', MD5('admin123'), 'Quản trị viên', 'admin@champong.vn', 'admin' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

-- 4) Kiểm tra: phải thấy một dòng admin có quyen = admin
SELECT id, username, hoten, quyen FROM users WHERE quyen = 'admin';
