-- BÀI 33: BẢNG NGƯỜI DÙNG (không cần sửa file này)
-- Thêm bảng vào CSDL bao_tri_php của bài 31, không đụng tới bảng may.
-- Chạy lại file này thì danh sách người dùng bị xóa sạch.

USE bao_tri_php;

DROP TABLE IF EXISTS nguoi_dung;
CREATE TABLE nguoi_dung(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten_dang_nhap VARCHAR(50) NOT NULL UNIQUE,
  mat_khau_hash VARCHAR(255) NOT NULL
);
