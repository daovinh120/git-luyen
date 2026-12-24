-- BÀI 24: ÔN TỔNG HỢP SQL (MySQL 8)
-- Chạy file bai24-du-lieu.sql trước. Làm theo thứ tự từ câu 1 đến câu 8.
-- Kết quả của bạn phải khớp phần "Mong đợi". Tên cột đầu ra đặt đúng như đề (dùng AS).
USE bao_tri_b24;

-- Câu 1 (JOIN nhiều bảng)
-- Liệt kê các lần bảo trì có loại 'sua chua', ngày cũ xếp trước.
-- Đầu ra: ngay, ten_may, ten_xuong, ten_ktv
-- Mong đợi 5 dòng:
--   2026-01-12 | May tien 1 | Xuong A | Kem
--   2026-03-05 | May phay 2 | Xuong B | Kem
--   2026-05-17 | May phay 2 | Xuong B | Cam
--   2026-07-08 | May tien 2 | Xuong A | Kem
--   2026-09-15 | May phay 1 | Xuong B | Cam
-- Viết ở đây:
SELECT lbt.ngay, m.ten AS ten_may, x.ten AS ten_xuong, ktv.ten AS ten_ktv 
FROM lich_bao_tri AS lbt 
  JOIN may_moc AS m ON lbt.may_id=m.id 
  JOIN ky_thuat_vien AS ktv ON lbt.ky_thuat_vien_id=ktv.id 
  JOIN xuong AS x ON m.xuong_id=x.id 
WHERE lbt.loai='sua chua' 
ORDER BY ngay ASC;


-- Câu 2 (LEFT JOIN + GROUP BY)
-- Đếm số máy của mỗi xưởng, xưởng không có máy vẫn phải hiện số 0. Xếp theo tên xưởng.
-- Đầu ra: ten_xuong, so_may
-- Mong đợi 4 dòng: Xuong A 3 | Xuong B 2 | Xuong C 1 | Xuong D 0
-- Viết ở đây:
SELECT x.ten AS ten_xuong, COUNT(m.id) AS so_may 
FROM xuong AS x 
  LEFT JOIN may_moc AS m ON x.id=m.xuong_id 
GROUP BY x.id 
ORDER BY x.ten;

-- Câu 3 (JOIN + GROUP BY + HAVING)
-- Tổng tiền phụ tùng của mỗi máy (so_luong nhân gia), chỉ hiện máy từ 1.000.000 trở lên,
-- tiền nhiều xếp trước.
-- Đầu ra: ten_may, tong_tien
-- Mong đợi 3 dòng: May phay 2 1750000 | May tien 2 1300000 | May tien 1 1000000
-- Viết ở đây:
SELECT m.ten AS ten_may, SUM(btpt.so_luong * pt.gia) AS tong_tien
FROM bao_tri_phu_tung AS btpt
  JOIN lich_bao_tri AS lbt ON btpt.bao_tri_id=lbt.id
  JOIN phu_tung AS pt ON pt.id=btpt.phu_tung_id
  JOIN may_moc AS m ON lbt.may_id=m.id
GROUP BY m.id
HAVING SUM(btpt.so_luong * pt.gia) >= 1000000
ORDER BY SUM(btpt.so_luong * pt.gia) DESC;


-- Câu 4 (CTE hoặc subquery)
-- Tìm kỹ thuật viên có số lần bảo trì LỚN HƠN số lần trung bình của một kỹ thuật viên.
-- Trung bình tính trên cả 4 người, người chưa làm lần nào tính là 0: 9 lần / 4 người = 2,25.
-- Số trung bình phải do SQL tự tính, không gõ thẳng 2.25.
-- Đầu ra: ten_ktv, so_lan (nhiều xếp trước)
-- Mong đợi 2 dòng: Kem 5 | Cam 3
-- Viết ở đây:
WITH dem_so_lan_bao_tri AS (
  SELECT ktv.id, ktv.ten, COUNT(lbt.id) AS so_lan
  FROM ky_thuat_vien AS ktv
    LEFT JOIN lich_bao_tri AS lbt ON ktv.id=lbt.ky_thuat_vien_id
  GROUP BY ktv.id
)
SELECT ktv.ten AS ten_ktv, dslbt.so_lan
FROM ky_thuat_vien AS ktv
  JOIN dem_so_lan_bao_tri AS dslbt ON ktv.id=dslbt.id
WHERE dslbt.so_lan > (SELECT AVG(so_lan) FROM dem_so_lan_bao_tri)
ORDER BY dslbt.so_lan DESC;

-- Câu 5 (UPDATE có WHERE)
-- Tăng giá 10% cho các phụ tùng có giá DƯỚI 200.000. Chỉ chạy UPDATE 1 lần.
-- Viết 3 lệnh: SELECT xem trước các dòng sắp bị sửa, UPDATE, SELECT cả bảng để kiểm tra.
-- Mong đợi: xem trước ra 3 dòng. Sau UPDATE:
--   Banh xe 110000 | Luoi dao 500000 | Vo lang 165000 | Dau noi 200000 | Day curoa 88000
-- Viết ở đây:
SELECT * FROM phu_tung WHERE gia < 200000;
UPDATE phu_tung SET gia=gia + (gia * 0.1) WHERE gia < 200000;
SELECT * FROM phu_tung;

-- Câu 6 (DELETE có WHERE)
-- Xóa các phụ tùng chưa từng dùng trong lần bảo trì nào.
-- Phải để SQL tự tìm ra, không gõ thẳng id hay tên phụ tùng.
-- Viết 3 lệnh: SELECT xem trước, DELETE, SELECT cả bảng để kiểm tra.
-- Mong đợi: xem trước ra 1 dòng (Day curoa). Sau DELETE còn 4 phụ tùng.
-- Viết ở đây:
SELECT pt.ten FROM phu_tung AS pt WHERE pt.id NOT IN (SELECT phu_tung_id FROM bao_tri_phu_tung);
DELETE FROM phu_tung WHERE id NOT IN (SELECT phu_tung_id FROM bao_tri_phu_tung);
SELECT * FROM phu_tung;

-- Câu 7 (TRANSACTION)
-- Ghi nhận 1 lần bảo trì mới, cả 3 việc nằm trong cùng 1 transaction rồi COMMIT:
--   a) Thêm lich_bao_tri: id 10, máy 5, ngày 2026-12-25, loại 'dinh ky', kỹ thuật viên 4
--   b) Thêm bao_tri_phu_tung: lần bảo trì 10 dùng 1 cái phụ tùng số 4
--   c) Đưa gio_chay của máy 5 về 0
-- Sau COMMIT, viết SELECT để kiểm tra.
-- Mong đợi: lich_bao_tri có 10 dòng, bao_tri_phu_tung có 10 dòng, máy 5 có gio_chay = 0,
-- các máy khác giữ nguyên giờ chạy.
-- Viết ở đây:
START TRANSACTION;
INSERT INTO lich_bao_tri VALUES (10, 5, '2026-12-25', 'dinh ky', 4);
INSERT INTO bao_tri_phu_tung VALUES (10, 4, 1);
UPDATE may_moc SET gio_chay=0 WHERE id=5;
COMMIT;
SELECT * FROM lich_bao_tri;
SELECT * FROM bao_tri_phu_tung;
SELECT * FROM may_moc;

-- Câu 8 (EXPLAIN + INDEX)
-- Cho câu truy vấn sau:
--   SELECT lbt.id, lbt.ngay, m.ten
--   FROM lich_bao_tri AS lbt
--     JOIN may_moc AS m ON m.id = lbt.may_id
--   WHERE lbt.ngay = '2026-05-17';
-- a) Chạy EXPLAIN câu trên, ghi lại cột type và key của dòng lbt.
-- b) Tạo ĐÚNG 1 index giúp câu này, tự chọn bảng và cột. Gợi ý: cột nào dùng để lọc mà chưa có index?
--    (Khóa chính và khóa ngoại thì MySQL đã có index sẵn.)
-- c) Chạy lại đúng EXPLAIN đó.
-- d) Viết 1 dòng chú thích: vì sao chọn cột đó.
-- Mong đợi ở dòng lbt: trước là type = ALL, key = NULL. Sau là type = ref, key = tên index của bạn.
-- Viết ở đây:

-- a: type=ALL, key=null
-- b: CREATE INDEX ngay_bao_tri ON lich_bao_tri(ngay);
-- c: type=ref, key=ngay_bao_tri
-- d: Tôi chọn cột ngày vì cột này được dùng để lọc
