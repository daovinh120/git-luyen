<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/ham.php';

$pdo = ketNoi(require __DIR__ . '/../cau-hinh.php');
/*
BÀI 33: ĐĂNG NHẬP, ĐĂNG XUẤT

Chỉ người đã đăng nhập mới xem, thêm, sửa, xóa được máy. Làm trên nhánh bai-33.

CHUẨN BỊ (đứng ở thư mục git-luyen)
  1. Chép cả bài 32 sang thư mục mới:   cp -r php/bai32 php/bai33
  2. Chép dang-nhap.php, dang-xuat.php, tao-nguoi-dung.php vào php/bai33/
     và bai33-nguoi-dung.sql vào sql/
  3. Tạo bảng người dùng:   mysql -u root -p < sql/bai33-nguoi-dung.sql
  4. Chạy:                  php -S localhost:8000 -t php/bai33

Vì sao không lưu thẳng mật khẩu vào MySQL: lộ CSDL là lộ mật khẩu của mọi người.
Ta chỉ lưu bản "băm" (hash), từ bản băm không tính ngược lại được mật khẩu.

Đồ nghề mới:
  password_hash('abc', PASSWORD_DEFAULT)   => chuỗi dài như '$2y$12$...'
                                           mỗi lần gọi ra một chuỗi KHÁC NHAU, nên không
                                           so sánh được bằng === hay WHERE trong SQL
  password_verify('abc', $hash)            => true nếu 'abc' đúng là mật khẩu của $hash đó
  session_regenerate_id(true)              đổi mã session. Gọi ngay khi đăng nhập thành công,
                                           để ai biết mã session cũ cũng không dùng được.

CÂU 1 (ham.php): taoNguoiDung(PDO $pdo, string $ten, string $matKhau): int
  Băm mật khẩu rồi INSERT vào bảng nguoi_dung. Trả về id, kiểu số nguyên.
  Thử: php php/bai33/tao-nguoi-dung.php kem thu12345   => Da tao nguoi dung, id 1
  Vào MySQL SELECT bảng nguoi_dung: cột mat_khau_hash phải là chuỗi $2y$..., không phải thu12345.

CÂU 2 (ham.php): kiemTraDangNhap(PDO $pdo, string $ten, string $matKhau): ?array
  Tìm người dùng theo ten_dang_nhap, rồi kiểm tra mật khẩu bằng password_verify.
  Đúng cả hai: trả về ['id' => 1, 'ten' => 'kem'].
  Sai tên hoặc sai mật khẩu: trả về null.

CÂU 3 (file này): trang đăng nhập, xem phần dưới.

CÂU 4 (ham.php): yeuCauDangNhap(): void
  Chưa có $_SESSION['nguoiDung'] thì header('Location: dang-nhap.php') rồi exit.
  Gọi hàm này trong index.php và sua.php, ngay sau dòng require ham.php.
  Phải đứng trước phần xử lý POST, nếu không người lạ vẫn xóa được máy.

CÂU 5 (index.php và dang-xuat.php):
  index.php: hiện dòng "Xin chào, kem" và 1 form method="post" action="dang-xuat.php"
  có nút "Đăng xuất".
  dang-xuat.php: xem trong file đó.
*/

$ten = '';
$loi = '';

// CÂU 3, phần xử lý. Khi POST:
//   1. Lấy 'ten' (có trim) và 'mat_khau' (KHÔNG trim, dấu cách cũng là một phần mật khẩu).
//      Nhớ trường hợp thiếu khóa.
//   2. Gọi kiemTraDangNhap.
//   3. Đúng:  session_regenerate_id(true), cất kết quả vào $_SESSION['nguoiDung'],
//             chuyển về index.php rồi exit.
//      Sai:   $loi = 'Sai tên đăng nhập hoặc mật khẩu'
//             Dùng đúng 1 câu này cho cả hai trường hợp. Nếu báo riêng "sai mật khẩu"
//             thì kẻ xấu biết tên đăng nhập đó có thật.
// Viết code ở đây:
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $ten = trim($_POST['ten'] ?? '');
  $matKhau = $_POST['mat_khau'] ?? '';
  $user = kiemTraDangNhap($pdo, $ten, $matKhau);
  if (! $user) {
    $loi = 'Sai tên đăng nhập hoặc mật khẩu';
  } else {
    session_regenerate_id(true);
    $_SESSION['nguoiDung'] = $user;
    header('Location: index.php');
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <style>
        .loi { color: red; }
    </style>
</head>
<body>
    <h1>Đăng nhập</h1>

    <!-- CÂU 3, phần HTML: có $loi thì hiện trong thẻ p class="loi".
         Form method="post" gồm ô tên (type="text", name="ten"), ô mật khẩu
         (type="password", name="mat_khau") và nút "Đăng nhập". Mỗi ô có label bấm được.
         Nhập sai thì ô tên giữ chữ vừa gõ, ô mật khẩu luôn để trống. -->

    <form action="<?= e($_SERVER['PHP_SELF']) ?>" method="post">
      <div class="form-group">
        <label for="ten">Tên</label>
        <input type="text" name="ten" id="ten" value="<?= e($ten) ?>" />
      </div>
      <div class="form-group">
        <label for="mat_khau">Mật khẩu</label>
        <input type="password" name="mat_khau" id="mat_khau"/>
      </div>
      <div class="form-group">
        <button type="submit">Đăng nhập</button>
      </div>
      <?php if ($loi !== '') : ?>
        <p class="loi"><?= e($loi) ?></p>
      <?php endif ?>
    </form>
</body>
</html>
<?php
/*
CHECKLIST: thử theo đúng thứ tự, bắt đầu bằng cửa sổ ẩn danh mới
  [ ] Mở index.php khi chưa đăng nhập          bị chuyển sang trang đăng nhập
  [ ] Mở sua.php?id=2 khi chưa đăng nhập       bị chuyển sang trang đăng nhập
  [ ] Đăng nhập kem / sai                      báo lỗi, ô tên vẫn là kem, ô mật khẩu trống
  [ ] Đăng nhập khongco / thu12345             báo đúng câu lỗi như trên
  [ ] Đăng nhập kem / thu12345                 vào danh sách, có "Xin chào, kem"
  [ ] Thêm, sửa, xóa máy                       vẫn chạy như bài 32
  [ ] Bấm Đăng xuất                            về trang đăng nhập, mở lại index.php vẫn bị chặn
  [ ] Chưa đăng nhập mà gửi lệnh xóa, gõ ở Terminal (thay 2 bằng id máy đang có):
        curl -i -d "hanh_dong=xoa&id=2" http://localhost:8000/index.php
      thấy "302" và "Location: dang-nhap.php", máy đó vẫn còn

NỘP BÀI
  [ ] Mỗi câu 1 commit, làm trên nhánh bai-33
  [ ] Push xong nhớ bấm "Create pull request" trên GitHub, rồi gửi link PR MỚI
*/

