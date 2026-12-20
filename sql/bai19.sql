--Đếm tổng số máy
SELECT COUNT(*) FROM may_moc;

--Tổng và trung bình giờ chạy của tất cả máy
SELECT SUM(gio_chay), AVG(gio_chay) FROM may_moc;

--Mỗi xưởng có bao nhiêu máy và tổng giờ chạy là bao nhiêu, dùng GROUP BY xuong
SELECT x.ten, count(m.id) tong_may, SUM(gio_chay) tong_gio_chay
FROM may_moc m
	RIGHT JOIN xuong x
    	ON m.xuong=x.ten
GROUP BY x.ten;
