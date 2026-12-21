-- Tao bang ky thuat vien
CREATE TABLE IF NOT EXISTS ky_thuat_vien(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  sdt VARCHAR(11) NOT NULL
);
INSERT INTO ky_thuat_vien(ten, sdt) VALUES ('Kem', '0123456789'), ('Cam', '0213459876'), ('La', '321123654789');

-- Tao bang xuong
CREATE TABLE IF NOT EXISTS xuong(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  tang INT,
  quan_ly_id INT NOT NULL,
  FOREIGN KEY (quan_ly_id) REFERENCES ky_thuat_vien(id)
);
INSERT INTO xuong(ten, tang, quan_ly_id) VALUES ('Xuong A', 1, 1), 
('Xuong B', 2, 1), ('Xuong C', 3, 2);

-- Tao bang may moc
CREATE TABLE IF NOT EXISTS may_moc(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  loai VARCHAR(20) NOT NULL,
  gio_chay INT NOT NULL DEFAULT 0,
  xuong_id INT NOT NULL,
  FOREIGN KEY (xuong_id) REFERENCES xuong(id)
);
INSERT INTO may_moc(ten, loai, gio_chay, xuong_id) VALUES 
('May 1', 'tien', 1000, 1),
('May 2', 'khoan', 400, 3),
('May 3', 'tien', 10300, 2);


-- Tao bang phu tung
CREATE TABLE IF NOT EXISTS phu_tung(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  gia DECIMAL(12, 0) NOT NULL DEFAULT 0
);
INSERT INTO phu_tung(ten, gia) VALUES 
('Banh xe', 100000), ('Luoi dao', 500000), ('Vo lang', 100000);

-- Tao bang lich bao tri
CREATE TABLE IF NOT EXISTS lich_bao_tri(
  id INT PRIMARY KEY AUTO_INCREMENT,
  may_id INT NOT NULL,
  ngay DATE NOT NULL,
  loai VARCHAR(20) NOT NULL,
  ky_thuat_vien_id INT NOT NULL,
  FOREIGN KEY (may_id) REFERENCES may_moc(id),
  FOREIGN KEY (ky_thuat_vien_id) REFERENCES ky_thuat_vien(id)
);
INSERT INTO lich_bao_tri(may_id, ngay, loai, ky_thuat_vien_id) VALUES 
(4, '2026-01-12', 'sua chua', 5),
(5, '2026-05-17', 'sua chua', 6),
(6, '2026-02-22', 'dinh ky', 4);

-- Tao bang bao tri phu tung
CREATE TABLE IF NOT EXISTS bao_tri_phu_tung(
  bao_tri_id INT NOT NULL,
  phu_tung_id INT NOT NULL,
  so_luong INT NOT NULL DEFAULT 0,
  PRIMARY KEY (bao_tri_id, phu_tung_id),
  FOREIGN KEY (bao_tri_id) REFERENCES lich_bao_tri(id),
  FOREIGN KEY (phu_tung_id) REFERENCES phu_tung(id)
);
INSERT INTO bao_tri_phu_tung VALUES 
(1, 2, 10),
(1, 1, 5),
(2, 3, 20),
(2, 1, 40),
(3, 1, 10),
(3, 3, 11);

-- mỗi kỹ thuật viên đã bảo trì bao nhiêu lần
SELECT ktv.ten, COUNT(lbt.ky_thuat_vien_id)
FROM ky_thuat_vien AS ktv
  JOIN lich_bao_tri AS lbt
    ON ktv.id=lbt.ky_thuat_vien_id
GROUP BY ktv.id;

-- tổng chi phí phụ tùng theo từng máy
SELECT m.ten, SUM(btpt.so_luong * pt.gia) AS tong_chi_phi
FROM bao_tri_phu_tung AS btpt
  JOIN lich_bao_tri AS lbt
    ON btpt.bao_tri_id=lbt.id
  JOIN may_moc AS m
    ON lbt.may_id=m.id
  JOIN phu_tung AS pt
    ON btpt.phu_tung_id=pt.id
GROUP BY m.id;