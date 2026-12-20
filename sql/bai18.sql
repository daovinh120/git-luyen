-- Cau 1: Các máy ở Xuong A
SELECT * FROM may_moc WHERE xuong = 'Xuong A';

-- Cau 2: Các máy chạy từ 1000 giờ trở lên
SELECT * FROM may_moc WHERE gio_chay >= 1000;

-- Cau 3: Tất cả máy, xếp giờ chạy giảm dần
SELECT * FROM may_moc order by gio_chay DESC;

-- Cau 4: Máy loại Tien hoặc Phay
SELECT * FROM may_moc WHERE loai in ('Phay', 'Tien');

-- Cau 5: Máy có tên chứa chữ CNC
SELECT * FROM may_moc WHERE ten like '%cnc%';
