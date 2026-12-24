-- UPDATE tăng so_gio thêm 100 cho đúng một máy theo id
SELECT * FROM may_moc;
UPDATE may_moc SET gio_chay = gio_chay + 100 WHERE id=1;
SELECT * FROM may_moc;

-- UPDATE đổi xưởng của tất cả máy đang ở xưởng A sang xưởng B.
SELECT m.ten, x.ten FROM may_moc AS m JOIN xuong AS x ON m.xuong_id=x.id;
UPDATE may_moc SET xuong_id=2 WHERE xuong_id=1;
SELECT m.ten, x.ten FROM may_moc AS m JOIN xuong AS x ON m.xuong_id=x.id;

-- DELETE một lịch bảo trì theo id
-- Lệnh delete bên dưới lỗi vì bảng bao_tri_phu_tung đang có record tham chiếu đến lich_bao_tri thông qua khóa ngoại
DELETE FROM lich_bao_tri WHERE id=1;
-- Tương tự nếu xóa máy có lịch bảo trì cũng sẽ báo lỗi do bảng lich_bao_tri đang có khóa ngoại may_id với bảng may_moc nên khi xóa thằng tham chiéu sẽ bị lỗi.
-- Muốn xóa lịch số 1 thì phải xóa record ở bảng bao_tri_phu_tung trước vì bảng này có tham chiếu id của bảng lich_bao_tri
DELETE FROM bao_tri_phu_tung WHERE bao_tri_id = 1;
DELETE FROM lich_bao_tri WHERE id=1;

-- Dùng transaction: START TRANSACTION, INSERT một lịch bảo trì mới, UPDATE số giờ của máy đó, rồi ROLLBACK. Dùng SELECT chứng minh dữ liệu không đổi. Làm lại y hệt nhưng kết thúc bằng COMMIT và SELECT chứng minh dữ liệu đã đổi.
SELECT * FROM may_moc;
SELECT * FROM lich_bao_tri;
START TRANSACTION;
INSERT INTO lich_bao_tri(may_id, ngay, loai, ky_thuat_vien_id) VALUES (2, '2026-12-25', 'sua chua', 5);
UPDATE may_moc SET gio_chay=gio_chay+100 WHERE id=2;
ROLLBACK;
SELECT * FROM may_moc;
SELECT * FROM lich_bao_tri;

START TRANSACTION;
INSERT INTO lich_bao_tri(may_id, ngay, loai, ky_thuat_vien_id) VALUES (2, '2026-12-25', 'sua chua', 5);
UPDATE may_moc SET gio_chay=gio_chay+100 WHERE id=2;
COMMIT;
SELECT * FROM may_moc;
SELECT * FROM lich_bao_tri;

-- Dùng transaction khi làm các giao dịch ví dụ tiền bạc, chuyển khoản, đồng bộ dữ liệu. Nó an toàn vì chỉ cần 1 trong các bước thực thi của TRANSACTION lỗi thì ở các ngôn ngữ như php có thể try catch và sẽ trả lại nguyên bản trước đó mà không ảnh hưởng dữ liệu.
-- Nếu không dùng transaction thì khi một vài lệnh bị lỗi thì có thể nó dừng tại đó nhưng các câu lệnh trước đó thực thi thành công thì đã được cập nhật trên dữ liệu khiến dữ liệu không nhất quán, lỗi ảnh hưởng các logic sau.
