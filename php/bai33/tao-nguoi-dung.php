<?php
declare(strict_types=1);

// File cho sẵn (không sửa). Tạo tài khoản bằng dòng lệnh, chạy sau khi xong câu 1:
//   php php/bai33/tao-nguoi-dung.php kem thu12345
// Đây là mật khẩu để luyện tập, đừng dùng mật khẩu thật của mình.

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/ham.php';

if ($argc !== 3) {
    echo 'Cach dung: php php/bai33/tao-nguoi-dung.php ten_dang_nhap mat_khau' . PHP_EOL;
    exit(1);
}

$pdo = ketNoi(require __DIR__ . '/../cau-hinh.php');

try {
    $id = taoNguoiDung($pdo, $argv[1], $argv[2]);
    echo 'Da tao nguoi dung, id ' . $id . PHP_EOL;
} catch (PDOException $loi) {
    // 23000 là mã lỗi khi trùng giá trị ở cột UNIQUE
    if ($loi->getCode() !== '23000') {
        throw $loi;
    }
    echo 'Ten dang nhap da ton tai' . PHP_EOL;
    exit(1);
}

