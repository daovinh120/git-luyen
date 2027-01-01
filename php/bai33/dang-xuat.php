<?php
declare(strict_types=1);
session_start();

// CÂU 5: đăng xuất
// Chỉ đăng xuất khi REQUEST_METHOD là 'POST':
//   unset($_SESSION['nguoiDung']), rồi session_regenerate_id(true)
// Sau đó, dù là GET hay POST, đều chuyển về index.php rồi exit.
// (index.php sẽ tự chuyển sang trang đăng nhập nếu đã đăng xuất.)
// Viết code ở đây:

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['nguoiDung']);
    session_regenerate_id(true);
}

header('Location: index.php');
exit;