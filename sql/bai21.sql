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
    ngay DATE NOT NULL
);

CREATE TABLE IF NOT EXISTS chi_tiet_don(
    don_id INT NOT NULL,
    nha_cung_cap_id INT NOT NULL,
    vat_tu_id INT NOT NULL,
    so_luong INT NOT NULL DEFAULT 0,
    don_gia DECIMAL(10, 0) DEFAULT 0,
    PRIMARY KEY (don_id, nha_cung_cap_id, vat_tu_id),
    FOREIGN KEY (don_id) REFERENCES don(id),
    FOREIGN KEY (nha_cung_cap_id) REFERENCES nha_cung_cap(id),
    FOREIGN KEY (vat_tu_id) REFERENCES vat_tu(id)
);