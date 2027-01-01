<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/ham.php';

$pdo = ketNoi(require __DIR__ . '/../cau-hinh.php');
$duLieu = ['ten' => '', 'gio_chay' => '', 'xuong' => ''];
$loi = [];

// CÂU 3: thêm máy
// Khi POST có hanh_dong là 'them': làm như câu 4 bài 30, nhưng gọi themMay của PDO
// thay vì cất danh sách vào session. Thông báo vẫn cất trong session.
// Thành công: 'Đã thêm máy: ' nối với tên máy, rồi header('Location: index.php') và exit.
//
// CÂU 4: xóa máy
// Khi POST có hanh_dong là 'xoa': gọi xoaMay, rồi xem nó trả về gì:
//   true   => thông báo 'Đã xóa máy'
//   false  => thông báo 'Máy không tồn tại'   (ví dụ đã bị xóa ở tab khác)
// Cả hai trường hợp đều chuyển về index.php rồi exit.
//
// Viết code câu 3 và 4 ở đây:


// CÂU 2: lấy danh sách máy từ MySQL
$dsMay = layTatCa($pdo);   // Đổi [] thành lời gọi hàm layTatCa

$thongBao = $_SESSION['thongBao'] ?? '';
unset($_SESSION['thongBao']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý máy</title>
    <style>
        .loi { color: red; }
        .thanh-cong { color: green; }
    </style>
</head>
<body>
    <h1>Quản lý máy</h1>

    <?php if ($thongBao !== ''): ?>
        <p class="thanh-cong"><?= e($thongBao) ?></p>
    <?php endif; ?>

    <!-- CÂU 3: chép form thêm máy của bài 30 vào dưới đây -->

    <!-- CÂU 2: viết dòng "Có 4 máy" và bảng 5 cột: ID, Tên, Giờ chạy, Xưởng, cột cuối để trống tiêu đề.
         CÂU 4: cột cuối có form nút Xóa như bài 30.
         CÂU 5: cột cuối có thêm link Sửa, trỏ tới sua.php?id=... của máy ở dòng đó. -->
    <div id="result">
        <?php if (count($dsMay) === 0): ?>
            <p>Chưa có máy nào</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên</th>
                        <th>Giờ chạy</th>
                        <th>Xưởng</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dsMay as $may): ?>
                        <tr>
                            <td><?= e($may['ID']) ?></td>
                            <td><?= e($may['ten']) ?></td>
                            <td><?= e($may['gio_chay']) ?></td>
                            <td><?= e($may['xuong']) ?></td>
                            <td></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</body>
</html>
