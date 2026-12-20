-- Cau 1: Các máy ở Xuong A
SELECT * FROM may_moc WHERE xuong = 'Xuong A';

-- Cau 2: Các máy chạy từ 1000 giờ trở lên
SELECT * FROM may_moc WHERE gio_chay >= 1000;
