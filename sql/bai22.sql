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
