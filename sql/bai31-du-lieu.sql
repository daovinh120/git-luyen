-- BÀI 31: DỮ LIỆU MẪU (không cần sửa file này)
-- Tạo CSDL riêng tên bao_tri_php, không đụng tới CSDL cũ.
-- Muốn dữ liệu về như đầu thì chạy lại file này.

DROP DATABASE IF EXISTS bao_tri_php;
CREATE DATABASE bao_tri_php CHARACTER SET utf8mb4;
USE bao_tri_php;

CREATE TABLE may(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  gio_chay INT NOT NULL,
  xuong CHAR(1) NOT NULL
);

INSERT INTO may(ten, gio_chay, xuong) VALUES
('May tien 1', 1200, 'A'),
('May tien 2', 2500, 'A'),
('May phay 1', 800, 'B'),
('May khoan 1', 400, 'C');
