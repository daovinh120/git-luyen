-- UPDATE tăng so_gio thêm 100 cho đúng một máy theo id
SELECT * FROM may_moc;
UPDATE may_moc SET gio_chay = gio_chay + 100 WHERE id=1;
SELECT * FROM may_moc;

-- UPDATE đổi xưởng của tất cả máy đang ở xưởng A sang xưởng B.
SELECT m.ten, x.ten FROM may_moc AS m JOIN xuong AS x ON m.xuong_id=x.id;
UPDATE may_moc SET xuong_id=2 WHERE xuong_id=1;
SELECT m.ten, x.ten FROM may_moc AS m JOIN xuong AS x ON m.xuong_id=x.id;
