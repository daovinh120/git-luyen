-- Máy nào chưa từng được bảo trì
SELECT m.ten 
FROM may_moc AS m 
  LEFT JOIN lich_bao_tri AS lbt 
  ON m.id=lbt.may_id 
WHERE lbt.may_id IS NULL;

-- Mỗi xưởng có bao nhiêu máy, chỉ hiện xưởng có từ 2 máy trở lên
SELECT x.ten, COUNT(m.id) 
FROM xuong AS x 
  JOIN may_moc AS m 
  ON x.id=m.xuong_id 
GROUP BY x.ten 
HAVING COUNT(m.id) >= 2;

-- Mỗi kỹ thuật viên đã bảo trì bao nhiêu lần, kể cả người chưa làm lần nào (hiện số 0)
SELECT ktv.ten, COUNT(lbt.ky_thuat_vien_id) 
  FROM ky_thuat_vien AS ktv
  LEFT JOIN lich_bao_tri AS lbt
  ON ktv.id=lbt.ky_thuat_vien_id
GROUP BY ktv.id;

-- Phụ tùng dùng nhiều nhất: tổng so_luong theo từng phụ tùng, sắp giảm dần, lấy 3 dòng đầu
SELECT pt.ten, SUM(btpt.so_luong) AS tong_so_luong 
FROM phu_tung AS pt 
  JOIN bao_tri_phu_tung AS btpt 
  ON pt.id=btpt.phu_tung_id 
GROUP BY pt.id 
ORDER BY SUM(btpt.so_luong) DESC 
LIMIT 3;

-- Máy được bảo trì nhiều hơn số lần trung bình của tất cả máy
WITH bao_tri_may AS (
  SELECT lbt.may_id, COUNT(lbt.may_id) AS so_lan_bao_tri 
  FROM lich_bao_tri AS lbt
    RIGHT JOIN may_moc AS m
    ON m.id=lbt.may_id 
  GROUP BY m.id
) 
SELECT m.ten 
FROM may_moc AS m 
  JOIN bao_tri_may AS btm 
  ON m.id=btm.may_id 
WHERE btm.so_lan_bao_tri > (SELECT AVG(so_lan_bao_tri) FROM bao_tri_may);

EXPLAIN SELECT ktv.ten, COUNT(lbt.ky_thuat_vien_id)
  FROM ky_thuat_vien AS ktv
  LEFT JOIN lich_bao_tri AS lbt
  ON ktv.id=lbt.ky_thuat_vien_id
GROUP BY ktv.id;

-- Khi dùng index ta tạo index cho các cột hay dùng trong where, join, order by. Index giúp truy vấn nhanh hơn, nhưng khi chỉnh sửa thì sẽ gây chậm vì nó vừa thay đổi bảng gốc + bảng index. Tránh Index bừa làm tăng dung lượng và truy vấn nặng thêm
CREATE INDEX id_may_moc ON may_moc(id);

EXPLAIN SELECT ktv.ten, COUNT(lbt.ky_thuat_vien_id)
  FROM ky_thuat_vien AS ktv
  LEFT JOIN lich_bao_tri AS lbt
  ON ktv.id=lbt.ky_thuat_vien_id
GROUP BY ktv.id
