-- Tao bang ky thuat vien
CREATE TABLE IF NOT EXISTS ky_thuat_vien(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  sdt VARCHAR(11) NOT NULL
);

-- Tao bang xuong
CREATE TABLE IF NOT EXISTS xuong(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  tang INT,
  quan_ly_id INT NOT NULL,
  FOREIGN KEY (quan_ly_id) REFERENCES ky_thuat_vien(id)
);

-- Tao bang may moc
CREATE TABLE IF NOT EXISTS may_moc(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  loai VARCHAR(20) NOT NULL,
  gio_chay INT NOT NULL DEFAULT 0,
  xuong_id INT NOT NULL,
  FOREIGN KEY (xuong_id) REFERENCES xuong(id)
);

-- Tao bang phu tung
CREATE TABLE IF NOT EXISTS phu_tung(
  id INT PRIMARY KEY AUTO_INCREMENT,
  ten VARCHAR(50) NOT NULL,
  gia DECIMAL(12, 0) NOT NULL DEFAULT 0
);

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

-- Tao bang bao tri phu tung
CREATE TABLE IF NOT EXISTS bao_tri_phu_trung(
  bao_tri_id INT NOT NULL,
  phu_tung_id INT NOT NULL,
  so_luong INT NOT NULL DEFAULT 0,
  PRIMARY KEY (bao_tri_id, phu_tung_id),
  FOREIGN KEY (bao_tri_id) REFERENCES lich_bao_tri(id),
  FOREIGN KEY (phu_tung_id) REFERENCES phu_tung(id)
);