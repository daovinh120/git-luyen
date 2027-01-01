<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/ham.php';

yeuCauDangNhap();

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
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hanh_dong'])) {
    switch ($_POST['hanh_dong']) {
        case 'them':
            $duLieu = layDuLieu($_POST);
            $loi = kiemTra($duLieu);
            if (count($loi) === 0 
                && themMay($pdo, $duLieu['ten'], (int) $duLieu['gio_chay'], $duLieu['xuong'])) {
                $_SESSION['thongBao'] = 'Đã thêm máy: ' . $duLieu['ten'];
                header('Location: index.php');
                exit;
            }
            break;

        case 'xoa':
            $_SESSION['thongBao'] = (xoaMay($pdo, (int) ($_POST['id'] ?? 0)))
                ? 'Đã xóa máy' : 'Máy không tồn tại';
            header('Location: index.php');
            exit;
    }
}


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
    <div class="user">
        <p class="name">Xin chào, <?= e($_SESSION['nguoiDung']['ten']) ?></p>
        <form action="dang-xuat.php" method="post"><button type="submit">Đăng xuất</button></form>
    </div>

    <h1>Quản lý máy</h1>

    <?php if ($thongBao !== ''): ?>
        <p class="thanh-cong"><?= e($thongBao) ?></p>
    <?php endif; ?>

    <!-- CÂU 3: chép form thêm máy của bài 30 vào dưới đây -->
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <input type="hidden" name="hanh_dong" value="them"/>
        <div class="form-group">
            <label for="ten">Tên</label>
            <input type="text" id="ten" name="ten" value="<?php echo ! empty($loi) ? e($duLieu['ten'] ?? '') : ''; ?>"/>
            <?php if (isset($loi['ten'])) : ?>
                <p class="loi"><?php echo e($loi['ten']); ?></p>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="gio_chay">Giờ chạy</label>
            <input type="text" id="gio_chay" name="gio_chay" value="<?php echo ! empty($loi) ? e($duLieu['gio_chay'] ?? '') : ''; ?>"/>
            <?php if (isset($loi['gio_chay'])) : ?>
                <p class="loi"><?php echo e($loi['gio_chay']); ?></p>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="xuong">Xưởng</label>
            <input type="text" id="xuong" name="xuong" value="<?php echo ! empty($loi) ? e($duLieu['xuong'] ?? '') : ''; ?>"/>
            <?php if (isset($loi['xuong'])) : ?>
                <p class="loi"><?php echo e($loi['xuong']); ?></p>
            <?php endif; ?>
        </div>
        <button type="submit">Thêm</button>
    </form>

    <!-- CÂU 2: viết dòng "Có 4 máy" và bảng 5 cột: ID, Tên, Giờ chạy, Xưởng, cột cuối để trống tiêu đề.
         CÂU 4: cột cuối có form nút Xóa như bài 30.
         CÂU 5: cột cuối có thêm link Sửa, trỏ tới sua.php?id=... của máy ở dòng đó. -->
    <p>Có <?= count($dsMay) ?> máy</p>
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
                            <td><?= $may['id'] ?></td>
                            <td><?= e($may['ten']) ?></td>
                            <td><?= $may['gio_chay'] ?></td>
                            <td><?= e($may['xuong']) ?></td>
                            <td>
                                <a href="sua.php?id=<?= $may['id'] ?>">Sửa</a>
                                <form action="<?= e($_SERVER['PHP_SELF']) ?>" method="post">
                                    <input type="hidden" name="hanh_dong" value="xoa"/>
                                    <input type="hidden" name="id" value="<?= $may['id'] ?>" />
                                    <button type="submit">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</body>
</html>
