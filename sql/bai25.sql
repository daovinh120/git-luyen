-- BÀI 25: 5 CÂU SQL CUỐI (MySQL 8)
-- Dùng lại dữ liệu bài 24. Chạy lại file bai24-du-lieu.sql trước để dữ liệu về như đầu.
-- Làm theo thứ tự từ câu 1 đến câu 5. Tên cột đầu ra đặt đúng như đề (dùng AS).
USE bao_tri_b24;

-- Câu 1 (LEFT JOIN + MAX)
-- Ngày bảo trì gần nhất của từng máy, máy chưa bảo trì lần nào vẫn phải hiện. Xếp theo id máy.
-- Đầu ra: ten_may, ngay_gan_nhat
-- Mong đợi 6 dòng:
--   May tien 1  | 2026-04-10
--   May tien 2  | 2026-07-08
--   May phay 1  | 2026-09-15
--   May phay 2  | 2026-08-20
--   May khoan 1 | NULL
--   May mai 1   | NULL
-- Viết ở đây:
SELECT m.ten AS ten_may, MAX(lbt.ngay) AS ngay_gan_nhat 
FROM may_moc AS m 
  LEFT JOIN lich_bao_tri AS lbt ON m.id=lbt.may_id 
GROUP BY m.id 
ORDER BY m.id ASC;

-- Câu 2 (LEFT JOIN có điều kiện)
-- Đếm số lần 'sua chua' của từng máy, máy không có lần nào phải hiện số 0. Xếp theo id máy.
-- Đầu ra: ten_may, so_lan_sua
-- Mong đợi 6 dòng:
--   May tien 1 1 | May tien 2 1 | May phay 1 1 | May phay 2 2 | May khoan 1 0 | May mai 1 0
-- Gợi ý: nếu bạn chỉ ra 4 dòng, thử nghĩ điều kiện loai = 'sua chua' nên đặt ở WHERE hay ở ON.
-- Viết ở đây:
WITH lich_sua_chua AS (
  SELECT * FROM lich_bao_tri WHERE loai='sua chua'
)
SELECT m.ten AS ten_may, COUNT(lbt.loai) AS so_lan_sua
FROM may_moc AS m
  LEFT JOIN lich_sua_chua AS lbt ON m.id=lbt.may_id
GROUP BY m.id
ORDER BY m.id ASC;

-- Câu 3 (CTE hoặc subquery)
-- Máy có giờ chạy cao nhất của MỖI xưởng. Xưởng không có máy thì không cần hiện. Xếp theo tên xưởng.
-- Đầu ra: ten_xuong, ten_may, gio_chay
-- Mong đợi 3 dòng:
--   Xuong A | May tien 2  | 2500
--   Xuong B | May phay 2  | 3100
--   Xuong C | May khoan 1 | 400
-- Gợi ý: bước 1 tìm giờ chạy cao nhất của từng xưởng, bước 2 nối lại với may_moc để lấy tên máy.
-- Viết ở đây:
SELECT x.ten AS ten_xuong, m.ten AS ten_may, m.gio_chay AS gio_chay 
FROM xuong AS x 
  JOIN may_moc AS m ON x.id=m.xuong_id 
  JOIN (SELECT xuong_id, MAX(gio_chay) AS gio_chay FROM may_moc GROUP BY xuong_id) AS mgc ON mgc.xuong_id=x.id 
WHERE mgc.gio_chay=m.gio_chay 
ORDER BY x.ten;

-- Câu 4 (UPDATE có 2 điều kiện)
-- Chuyển các lịch bảo trì của Kem (kỹ thuật viên 1) từ ngày 2026-07-01 trở đi sang cho Minh (kỹ thuật viên 4).
-- Viết 3 lệnh: SELECT xem trước, UPDATE, SELECT cả bảng lich_bao_tri để kiểm tra.
-- Mong đợi: xem trước ra 2 dòng (id 7 và 8). Sau UPDATE, id 7 và 8 có ky_thuat_vien_id = 4,
-- các dòng khác giữ nguyên.
-- Viết ở đây:
SELECT * FROM lich_bao_tri WHERE ngay>='2026-07-01' AND ky_thuat_vien_id=1;
UPDATE lich_bao_tri SET ky_thuat_vien_id=4 WHERE ngay>='2026-07-01' AND ky_thuat_vien_id=1;
SELECT * FROM lich_bao_tri;

-- Câu 5 (TRANSACTION + DELETE)
-- Lần bảo trì số 4 bị nhập nhầm. Xóa nó cùng các dòng phụ tùng của nó, trong 1 transaction rồi COMMIT.
-- Tự nghĩ xem phải xóa bảng nào trước (nhớ lại lỗi khóa ngoại ở bài 23).
-- Sau COMMIT, viết SELECT để kiểm tra 2 bảng.
-- Mong đợi: lich_bao_tri còn 8 dòng, bao_tri_phu_tung còn 8 dòng, không còn dòng nào của lần bảo trì 4.
-- Viết ở đây:
START TRANSACTION;
DELETE FROM bao_tri_phu_tung WHERE bao_tri_id=4;
DELETE FROM lich_bao_tri WHERE id=4;
COMMIT;
SELECT * FROM lich_bao_tri;
SELECT * FROM bao_tri_phu_tung;
