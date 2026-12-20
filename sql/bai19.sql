--Đếm tổng số máy
SELECT COUNT(*) FROM may_moc;

--Tổng và trung bình giờ chạy của tất cả máy
SELECT SUM(gio_chay), AVG(gio_chay) FROM may_moc;
