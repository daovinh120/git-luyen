<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/ham.php';

$pdo = ketNoi(require __DIR__ . '/../cau-hinh.php');

// CÂU 5: trang sửa máy, mở bằng địa chỉ sua.php?id=3
//
// 1. Lấy id từ $_GET (thiếu thì coi là 0), đổi sang số nguyên, tìm bằng timMay.
//    Không có máy đó thì: http_response_code(404), echo 'Không tìm thấy máy', exit.
//
// 2. Mới mở trang (GET): 3 ô điền sẵn thông tin hiện tại của máy.
//    Chú ý: gio_chay lấy từ MySQL là số nguyên, mà e() chỉ nhận chuỗi.
//    Đổi bằng (string) ngay khi gán vào $duLieu.
//
// 3. Bấm Lưu (POST): lấy dữ liệu và kiểm tra bằng layDuLieu, kiemTra.
//    Có lỗi:   ở lại trang, hiện lỗi dưới từng ô, giữ chữ vừa gõ (không quay về giá trị cũ).
//    Không lỗi: gọi suaMay, cất thông báo 'Đã sửa máy: ' nối với tên mới vào session,
//               header('Location: index.php') rồi exit.
//
// Viết code ở đây:

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa máy</title>
    <style>
        .loi { color: red; }
    </style>
</head>
<body>
    <h1>Sửa máy</h1>

    <!-- Form method="post", không ghi action thì form tự gửi về đúng địa chỉ đang mở,
         giữ nguyên ?id=3. Gồm 3 ô như form thêm, nút "Lưu" và link "Quay lại" về index.php. -->


</body>
</html>
<?php
/*
CHECKLIST: thử theo đúng thứ tự
(chạy lại sql/bai31-du-lieu.sql trước để có đúng 4 máy ban đầu)
  [ ] Mở trang                       4 máy, không có Warning
  [ ] Thêm May han 1 / 0 / b         5 máy. Tắt server, bật lại, F5: vẫn 5 máy
  [ ] Thêm tên dài 51 ký tự          'Tên máy tối đa 50 ký tự', không bị trang lỗi của MySQL
  [ ] Thêm giờ chạy 1000001          lỗi ở ô giờ chạy
  [ ] Bấm Sửa ở máy id 3             3 ô điền sẵn: May phay 1, 800, B
  [ ] Sửa giờ chạy thành -5, Lưu     lỗi, ô vẫn hiện -5, trong bảng vẫn là 800
  [ ] Sửa giờ chạy thành 900, Lưu    về danh sách, "Đã sửa máy: May phay 1", chỉ máy 3 thay đổi
  [ ] Bấm Sửa rồi Lưu luôn           không đổi gì vẫn báo "Đã sửa máy", không lỗi
  [ ] Mở sua.php?id=99 và sua.php    "Không tìm thấy máy"
  [ ] Mở 2 tab, xóa cùng 1 máy       tab sau báo "Máy không tồn tại"
  [ ] Thêm máy tên <b>x</b>          hiện đúng chữ, không in đậm, ở cả danh sách lẫn trang sửa

NỘP BÀI
  [ ] php/cau-hinh.php vẫn không lên GitHub
  [ ] Mỗi câu 1 commit, làm trên nhánh bai-32, nộp bằng PR
*/
