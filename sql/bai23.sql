-- UPDATE tăng so_gio thêm 100 cho đúng một máy theo id
SELECT * FROM may_moc;
UPDATE may_moc SET gio_chay = gio_chay + 100 WHERE id=1;
SELECT * FROM may_moc;
