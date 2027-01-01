<?php
declare(strict_types=1);

/*
BÀI 32: TRANG QUẢN LÝ MÁY LƯU BẰNG MYSQL (xem, thêm, sửa, xóa)

Bài này ghép bài 30 (trang web) với bài 31 (PDO). Làm trên nhánh bai-32.
Chép 3 file vào thư mục mới php/bai32/:
  ham.php     chứa toàn bộ hàm, không in ra gì           (câu 1)
  index.php   danh sách, thêm, xóa                       (câu 2, 3, 4)
  sua.php     sửa 1 máy                                  (câu 5)

Dùng lại CSDL bao_tri_php và file php/cau-hinh.php của bài 31, không cần tạo mới.
Chạy (đứng ở thư mục git-luyen):   php -S localhost:8000 -t php/bai32
Rồi mở:                            http://localhost:8000

Đồ nghề mới:
  require __DIR__ . '/ham.php';     nạp file khác vào, dùng được mọi hàm trong đó.
                                    __DIR__ là thư mục chứa file đang viết.
  http_response_code(404);          báo cho trình duyệt là không tìm thấy trang
  mb_strlen('Máy')                  => 3   (đếm ký tự, strlen đếm byte nên ra số khác)

Vì sao tách file: index.php và sua.php đều cần ketNoi, kiemTra, e... Chép hàm sang cả
hai nơi thì sau này sửa một chỗ sẽ quên chỗ kia.
*/

// CÂU 1: gom hàm vào file này
//
// a) Chép từ bài 30:  e, layDuLieu, kiemTra
// b) Chép từ bài 31:  ketNoi, layTatCa, timMay, themMay, xoaMay
//    (themMay lấy bản của bài 31, không lấy bản của bài 30)
//
// c) Sửa kiemTra cho khớp với bảng trong MySQL (cột ten chỉ chứa được 50 ký tự):
//      'ten'       dài quá 50 ký tự      => 'Tên máy tối đa 50 ký tự'
//                  (đúng 50 ký tự là hợp lệ, dùng mb_strlen)
//      'gio_chay'  không phải số nguyên từ 0 đến 1000000
//                                        => 'Giờ chạy phải là số nguyên từ 0 đến 1000000'
//                  (0 và 1000000 đều hợp lệ)
//
// d) Viết hàm mới suaMay(PDO $pdo, int $id, string $ten, int $gioChay, string $xuong): void
//    Việc làm: UPDATE máy có id đó. void nghĩa là hàm không trả về gì.
//    Nhớ có WHERE, thiếu là sửa cả bảng. Dùng prepare.
//
// Viết ở đây:

function suaMay(PDO $pdo, int $id, string $ten, int $gioChay, string $xuong): void {
    $stmt = $pdo->prepare('UPDATE may SET ten=:ten, gio_chay=:gio_chay, xuong=:xuong WHERE id=:id');
    $stmt->execute(['ten' => $ten, 'gio_chay' => $gioChay, 'xuong' => $xuong, 'id' => $id]);
}

function e(string $chuoi): string
{
    return htmlspecialchars($chuoi);
}

function layDuLieu(array $post): array {
    $result = [];
    $result['ten'] = trim($post['ten'] ?? '');
    $result['gio_chay'] = trim($post['gio_chay'] ?? '');
    $result['xuong'] = trim(strtoupper($post['xuong'] ?? ''));
    return $result;
}

function kiemTra(array $duLieu): array {
    $errors = [];

    if ($duLieu['ten'] === '') {
        $errors['ten'] = 'Chưa nhập tên máy';
    } elseif (mb_strlen($duLieu['ten']) > 50) {
        $errors['ten'] = 'Tên máy tối đa 50 ký tự';
    }

    if (! ctype_digit($duLieu['gio_chay']) || intval($duLieu['gio_chay']) < 0 || intval($duLieu['gio_chay']) > 1000000) {
        $errors['gio_chay'] = 'Giờ chạy phải là số nguyên từ 0 đến 1000000';
    }

    if (! in_array($duLieu['xuong'], ['A', 'B', 'C'], true)) {
        $errors['xuong'] = 'Xưởng phải là A, B hoặc C';
    }
    
    return $errors;
}

function ketNoi(array $cauHinh): PDO
{
    $dsn = "mysql:host={$cauHinh['host']};dbname={$cauHinh['csdl']};charset=utf8mb4";

    return new PDO($dsn, $cauHinh['user'], $cauHinh['mat_khau'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // câu SQL sai thì ném lỗi
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // mỗi dòng là mảng có khóa là tên cột
        PDO::ATTR_EMULATE_PREPARES => false,                // để MySQL tự xử lý prepare
    ]);
}

function layTatCa(PDO $pdo): array {
    $sql = 'SELECT * FROM may ORDER BY id ASC;';
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

function timMay(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare('SELECT * FROM may WHERE id=:id');
    $stmt->execute(['id' => $id]);
    $may = $stmt->fetch();
    return $may ?: null;
}

function themMay(PDO $pdo, string $ten, int $gioChay, string $xuong): int {
    $stmt = $pdo->prepare('INSERT INTO may(ten, gio_chay, xuong) VALUES (:ten, :gio_chay, :xuong);');
    $stmt->execute(['ten' => $ten, 'gio_chay' => $gioChay, 'xuong' => $xuong,]);
    return (int) $pdo->lastInsertId();
}

function xoaMay(PDO $pdo, int $id): bool {
    $stmt = $pdo->prepare('DELETE FROM may WHERE id=:id;');
    $stmt->execute(['id' => $id]);
    return $stmt->rowCount() > 0;
}

function taoNguoiDung(PDO $pdo, string $ten, string $matKhau): int {
    $hashPassword = password_hash($matKhau, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO nguoi_dung(ten_dang_nhap, mat_khau_hash) VALUES (:ten, :matKhau)');
    $stmt->execute(['ten' => $ten, 'matKhau' => $hashPassword,]);
    return (int) $pdo->lastInsertId();
}

function kiemTraDangNhap(PDO $pdo, string $ten, string $matKhau): ?array {
    $stmt = $pdo->prepare('SELECT * FROM nguoi_dung WHERE ten_dang_nhap=:ten;');
    $stmt->execute(['ten' => $ten,]);
    $nguoi_dung = $stmt->fetch();
    return ($nguoi_dung && password_verify($matKhau, $nguoi_dung['mat_khau_hash']))
        ? ['id' => $nguoi_dung['id'], 'ten' => $nguoi_dung['ten_dang_nhap'], ] 
        : null;
}

function yeuCauDangNhap(): void {
    if (! isset($_SESSION['nguoiDung'])) {
        header('Location: dang-nhap.php');
        exit;
    }
}