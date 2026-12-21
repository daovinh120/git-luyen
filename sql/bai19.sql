-- Đếm tổng số máy
SELECT COUNT(*) FROM may_moc;

-- Tổng và trung bình giờ chạy của tất cả máy
SELECT SUM(gio_chay), AVG(gio_chay) FROM may_moc;

-- Mỗi xưởng có bao nhiêu máy và tổng giờ chạy là bao nhiêu, dùng GROUP BY xuong
SELECT x.ten, count(m.id) AS tong_may, SUM(gio_chay) AS tong_gio_chay
FROM may_moc AS m
	JOIN xuong AS x
    	ON m.xuong=x.ten
GROUP BY x.ten;

-- Các loại máy có tổng giờ chạy từ 2000 trở lên, dùng GROUP BY loai và HAVING
SELECT loai, SUM(gio_chay) AS tong_gio_chay
FROM may_moc
GROUP BY loai
HAVING SUM(gio_chay) >= 2000;

-- Liệt kê tên máy kèm quản lý xưởng của máy đó, dùng INNER JOIN trên may_moc.xuong = xuong.ten
SELECT m.ten, x.quan_ly
FROM may_moc AS m
	JOIN xuong AS x
    	ON m.xuong=x.ten;

-- Liệt kê mọi xưởng kèm số máy, kể cả xưởng không có máy, dùng LEFT JOIN và COUNT(may_moc.id)
SELECT x.ten, COUNT(m.id)
FROM xuong AS x
	LEFT JOIN may_moc AS m
    	ON x.ten=m.xuong
GROUP BY x.ten;
