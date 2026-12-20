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

--Các loại máy có tổng giờ chạy từ 2000 trở lên, dùng GROUP BY loai và HAVING
SELECT loai, SUM(gio_chay) tong_gio_chay
FROM may_moc
GROUP BY loai
HAVING SUM(gio_chay) >= 2000;

-Liệt kê tên máy kèm quản lý xưởng của máy đó, dùng INNER JOIN trên may_moc.xuong = xuong.ten
SELECT m.ten, x.quan_ly
FROM may_moc m
	JOIN xuong x
    	ON m.xuong=x.ten;
