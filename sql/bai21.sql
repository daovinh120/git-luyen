-- Tách bảng ra: nha_cung_cap (id, ten, sdt), vat_tu (id, ten, don_vi), don (id, ngay), chi_tiet_don (don_id, nha_cung_cap_id, vat_tu_id, so_luong, don_gia)
-- Cột id độc nhất, không trùng, không rỗng. Các bảng quan hệ với nhau thông qua các cột khóa chính, khóa ngoại
-- Dùng id làm khóa ngoại vì dữ liệu thống nhất và thường không thay đổi. Nếu dùng các kiểu như varchar, ... thì việc so sánh ký tự đôi lúc sẽ khó khăn và gây, dẫn đến sai dữ liệu

CREATE TABLE IF NOT EXISTS nha_cung_cap(
    id INT PRIMARY KEY AUTO_INCREMENT,
    ten VARCHAR(50) NOT NULL,
    sdt VARCHAR(11) NOT NULL
);

CREATE TABLE IF NOT EXISTS vat_tu(
    id INT PRIMARY KEY AUTO_INCREMENT,
    ten VARCHAR(50) NOT NULL,
    don_vi VARCHAR(10) NOT NULL
);

CREATE TABLE IF NOT EXISTS don(
    id INT PRIMARY KEY AUTO_INCREMENT,
    ngay DATE NOT NULL,
    nha_cung_cap_id INT NOT NULL,
    FOREIGN KEY (nha_cung_cap_id) REFERENCES nha_cung_cap(id)
);

CREATE TABLE IF NOT EXISTS chi_tiet_don(
    don_id INT NOT NULL,
    vat_tu_id INT NOT NULL,
    so_luong INT NOT NULL DEFAULT 0,
    don_gia DECIMAL(10, 0) NOT NUll DEFAULT 0,
    PRIMARY KEY (don_id, vat_tu_id),
    FOREIGN KEY (don_id) REFERENCES don(id),
    FOREIGN KEY (vat_tu_id) REFERENCES vat_tu(id)
);

INSERT INTO nha_cung_cap(ten, sdt) VALUES ('Cong ty An Phat', '0901111111'), ('Cong ty Binh Minh', '0902222222');
INSERT INTO vat_tu(ten, don_vi) VALUES ('Dau nhot', 'lit'), ('Gang tay', 'doi'), ('Day curoa', 'soi');
INSERT INTO don(ngay, nha_cung_cap_id) VALUES ('2026-12-01', 1), ('2026-12-03', 2), ('2026-12-05', 1);
INSERT INTO chi_tiet_don VALUES 
(1, 1, 20, 80000),
(1, 2, 50, 12000),
(2, 1, 10, 85000),
(3, 3, 5, 150000);

-- Tổng tiền của từng đơn nhập
SELECT d.id AS ma_don, SUM(ctd.don_gia * ctd.so_luong) AS tong_tien
FROM don AS d
    JOIN chi_tiet_don AS ctd
    ON d.id=ctd.don_id
GROUP BY d.id;

-- Mỗi nhà cung cấp có bao nhiêu đơn.
SELECT ncc.ten, COUNT(d.id) AS tong_so_don
FROM nha_cung_cap AS ncc
    JOIN don AS d
        ON ncc.id=d.nha_cung_cap_id
GROUP BY ncc.id;

-- Vật tư nào được nhập với đơn giá thay đổi giữa các đơn.
SELECT DISTINCT vt.ten
FROM chi_tiet_don AS ctd1
    JOIN chi_tiet_don AS ctd2
        ON ctd1.vat_tu_id=ctd2.vat_tu_id
    JOIN vat_tu AS vt
        ON vt.id=ctd1.vat_tu_id
WHERE ctd1.don_gia<>ctd2.don_gia;