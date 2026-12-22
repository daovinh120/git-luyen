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
  SELECT may_id, COUNT(*) AS so_lan_bao_tri 
  FROM lich_bao_tri 
  GROUP BY may_id
) 
SELECT m.ten 
FROM may_moc AS m 
  JOIN bao_tri_may AS btm 
  ON m.id=btm.may_id 
WHERE btm.so_lan_bao_tri > (SELECT AVG(so_lan_bao_tri) FROM bao_tri_may);
