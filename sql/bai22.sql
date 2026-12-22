-- Máy nào chưa từng được bảo trì
SELECT m.ten 
FROM may_moc AS m 
  LEFT JOIN lich_bao_tri AS lbt 
  ON m.id=lbt.may_id 
WHERE lbt.may_id IS NULL;

