-- BÀI 24: DỮ LIỆU MẪU (không cần sửa file này)
-- Chạy cả file 1 lần trước khi làm bài. File tạo CSDL RIÊNG tên bao_tri_b24,
-- không đụng tới CSDL cũ của bạn. Lỡ tay sửa/xóa sai dữ liệu thì chạy lại file là về như đầu.

DROP DATABASE IF EXISTS bao_tri_b24;
CREATE DATABASE bao_tri_b24 CHARACTER SET utf8mb4;
USE bao_tri_b24;

CREATE TABLE ky_thuat_vien(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  sdt VARCHAR(11) NOT NULL
);
INSERT INTO ky_thuat_vien(id, ten, sdt) VALUES
(1, 'Kem', '0123456789'),
(2, 'Cam', '0213459876'),
(3, 'La', '0321123654'),
(4, 'Minh', '0987654321');

CREATE TABLE xuong(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  tang INT,
  quan_ly_id INT NOT NULL,
  FOREIGN KEY (quan_ly_id) REFERENCES ky_thuat_vien(id)
);
INSERT INTO xuong(id, ten, tang, quan_ly_id) VALUES
(1, 'Xuong A', 1, 1),
(2, 'Xuong B', 2, 1),
(3, 'Xuong C', 3, 2),
(4, 'Xuong D', 1, 3);

CREATE TABLE may_moc(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  loai VARCHAR(20) NOT NULL,
  gio_chay INT NOT NULL DEFAULT 0,
  xuong_id INT NOT NULL,
  FOREIGN KEY (xuong_id) REFERENCES xuong(id)
);
INSERT INTO may_moc(id, ten, loai, gio_chay, xuong_id) VALUES
(1, 'May tien 1', 'tien', 1200, 1),
(2, 'May tien 2', 'tien', 2500, 1),
(3, 'May phay 1', 'phay', 800, 2),
(4, 'May phay 2', 'phay', 3100, 2),
(5, 'May khoan 1', 'khoan', 400, 3),
(6, 'May mai 1', 'mai', 1000, 1);

CREATE TABLE phu_tung(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  gia DECIMAL(12, 0) NOT NULL
);
INSERT INTO phu_tung(id, ten, gia) VALUES
(1, 'Banh xe', 100000),
(2, 'Luoi dao', 500000),
(3, 'Vo lang', 150000),
(4, 'Dau noi', 200000),
(5, 'Day curoa', 80000);

CREATE TABLE lich_bao_tri(
  id INT PRIMARY KEY AUTO_INCREMENT,
  may_id INT NOT NULL,
  ngay DATE NOT NULL,
  loai VARCHAR(20) NOT NULL,
  ky_thuat_vien_id INT NOT NULL,
  FOREIGN KEY (may_id) REFERENCES may_moc(id),
  FOREIGN KEY (ky_thuat_vien_id) REFERENCES ky_thuat_vien(id)
);
INSERT INTO lich_bao_tri(id, may_id, ngay, loai, ky_thuat_vien_id) VALUES
(1, 1, '2026-01-12', 'sua chua', 1),
(2, 2, '2026-02-22', 'dinh ky', 2),
(3, 4, '2026-03-05', 'sua chua', 1),
(4, 1, '2026-04-10', 'dinh ky', 3),
(5, 4, '2026-05-17', 'sua chua', 2),
(6, 3, '2026-05-17', 'dinh ky', 1),
(7, 2, '2026-07-08', 'sua chua', 1),
(8, 4, '2026-08-20', 'dinh ky', 1),
(9, 3, '2026-09-15', 'sua chua', 2);

CREATE TABLE bao_tri_phu_tung(
  bao_tri_id INT NOT NULL,
  phu_tung_id INT NOT NULL,
  so_luong INT NOT NULL,
  PRIMARY KEY (bao_tri_id, phu_tung_id),
  FOREIGN KEY (bao_tri_id) REFERENCES lich_bao_tri(id),
  FOREIGN KEY (phu_tung_id) REFERENCES phu_tung(id)
);
INSERT INTO bao_tri_phu_tung(bao_tri_id, phu_tung_id, so_luong) VALUES
(1, 2, 1),
(1, 1, 2),
(2, 3, 2),
(3, 2, 2),
(4, 1, 3),
(5, 4, 3),
(7, 2, 2),
(8, 3, 1),
(9, 2, 1);
