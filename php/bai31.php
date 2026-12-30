<?php
declare(strict_types=1);

/*
BÀI 31: NỐI PHP VỚI MYSQL BẰNG PDO

Tên file: php/bai31.php, làm trên nhánh bai-31.
Bài này chạy bằng dòng lệnh như bài 26, 27, chưa làm trang web.

CHUẨN BỊ (đứng ở thư mục git-luyen)
  1. Chép bai31-du-lieu.sql vào sql/, chép cau-hinh.mau.php và bai31.php vào php/
  2. Tạo CSDL:                 mysql -u root -p < sql/bai31-du-lieu.sql
  3. Tạo file cấu hình thật:   cp php/cau-hinh.mau.php php/cau-hinh.php
     rồi mở php/cau-hinh.php điền mật khẩu MySQL của máy mình
  4. Chặn file đó khỏi Git:    echo "php/cau-hinh.php" >> .gitignore
     Gõ git status, KHÔNG được thấy php/cau-hinh.php. Repo đang công khai,
     lỡ commit mật khẩu là ai cũng đọc được.
  5. Chạy thử:                 php php/bai31.php   => in ra "Ket noi OK"

Đồ nghề mới. Có 2 cách chạy câu SQL:

  a) Câu SQL cố định, không có dữ liệu từ bên ngoài:
       $stmt = $pdo->query('SELECT ... FROM ...');

  b) Câu SQL có dữ liệu từ bên ngoài: đặt :ten_cho_trong, KHÔNG nối chuỗi
       $stmt = $pdo->prepare('SELECT ... WHERE gio_chay > :gio');
       $stmt->execute(['gio' => 1000]);

  Lấy kết quả từ $stmt:
       $stmt->fetchAll()     => mảng các dòng, không có dòng nào thì là []
       $stmt->fetch()        => 1 dòng (mảng có khóa), không có thì là false
       $stmt->rowCount()     => số dòng bị ảnh hưởng, dùng cho INSERT, UPDATE, DELETE
       $pdo->lastInsertId()  => id vừa INSERT, là CHUỖI, ví dụ '5'

  Dấu -> dùng để gọi hàm của đối tượng, giống dấu chấm bên JS: $pdo->query() ~ pdo.query()

Vì sao cấm nối chuỗi: nếu viết "WHERE xuong = '" . $xuong . "'" và người dùng gõ
  A' OR '1'='1
thì câu SQL thành WHERE xuong = 'A' OR '1'='1', lấy ra toàn bộ bảng. Lỗi này gọi là
SQL injection. Dùng prepare thì dữ liệu chỉ là dữ liệu, không thể thành lệnh SQL.
*/

// Hàm kết nối cho sẵn (không sửa)
function ketNoi(array $cauHinh): PDO
{
    $dsn = "mysql:host={$cauHinh['host']};dbname={$cauHinh['csdl']};charset=utf8mb4";

    return new PDO($dsn, $cauHinh['user'], $cauHinh['mat_khau'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // câu SQL sai thì ném lỗi
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // mỗi dòng là mảng có khóa là tên cột
        PDO::ATTR_EMULATE_PREPARES => false,                // để MySQL tự xử lý prepare
    ]);
}

$pdo = ketNoi(require __DIR__ . '/cau-hinh.php');
echo 'Ket noi OK' . PHP_EOL;


// Câu 1: layTatCa(PDO $pdo): array
// Đầu ra: tất cả máy trong bảng may, xếp theo id tăng dần. Mỗi máy đủ 4 cột.
// Viết hàm ở đây:
function layTatCa(PDO $pdo): array {
    $sql = 'SELECT * FROM may ORDER BY id ASC;';
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

foreach (layTatCa($pdo) as $may) {
    echo $may['id'] . '. ' . $may['ten'] . PHP_EOL;
}
// Mong đợi 4 dòng:
//   1. May tien 1
//   2. May tien 2
//   3. May phay 1
//   4. May khoan 1


// Câu 2: layTheoXuong(PDO $pdo, string $xuong): array
// Đầu ra: các máy thuộc xưởng đó, xếp theo id. Không có máy nào thì trả về [].
// Bắt buộc dùng prepare + execute.
// Viết hàm ở đây:
function layTheoXuong(PDO $pdo, string $xuong): array {
    $stmt = $pdo->prepare('SELECT * FROM may WHERE xuong=:xuong ORDER BY id ASC');
    $stmt->execute(['xuong' => $xuong]);
    return $stmt->fetchAll();
}

echo count(layTheoXuong($pdo, 'A')) . PHP_EOL;              // Mong đợi: 2
echo count(layTheoXuong($pdo, 'Z')) . PHP_EOL;              // Mong đợi: 0
echo count(layTheoXuong($pdo, "A' OR '1'='1")) . PHP_EOL;   // Mong đợi: 0 (ra 4 là bị SQL injection)


// Câu 3: timMay(PDO $pdo, int $id): ?array
// Đầu ra: máy có id đó, không có thì trả về null.
// Chú ý: fetch() trả về false khi không có dòng nào, còn hàm này phải trả về null.
// Viết hàm ở đây:
function timMay(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare('SELECT * FROM may WHERE id=:id');
    $stmt->execute(['id' => $id]);
    $may = $stmt->fetch();
    return $may ? $may : null;
}

echo timMay($pdo, 3)['ten'] . PHP_EOL;   // Mong đợi: May phay 1
var_dump(timMay($pdo, 99));              // Mong đợi: NULL


// Câu 4: themMay(PDO $pdo, string $ten, int $gioChay, string $xuong): int
// Việc làm: INSERT 1 máy. Đầu ra: id của máy vừa thêm, kiểu số nguyên.
// Viết hàm ở đây:
function themMay(PDO $pdo, string $ten, int $gioChay, string $xuong): int {
    $stmt = $pdo->prepare('INSERT INTO may(ten, gio_chay, xuong) VALUES (:ten, :gio_chay, :xuong);');
    $stmt->execute(['ten' => $ten, 'gio_chay' => $gioChay, 'xuong' => $xuong,]);
    return (int) $pdo->lastInsertId();
}

$id = themMay($pdo, "May han O'Neil", 0, 'B');
var_dump(is_int($id));                      // Mong đợi: bool(true)
echo timMay($pdo, $id)['ten'] . PHP_EOL;    // Mong đợi: May han O'Neil
echo count(layTatCa($pdo)) . PHP_EOL;       // Mong đợi: 5


// Câu 5: xoaMay(PDO $pdo, int $id): bool
// Việc làm: DELETE máy có id đó. Đầu ra: true nếu có xóa được, false nếu id không tồn tại.
// Viết hàm ở đây:
function xoaMay(PDO $pdo, int $id): bool {
    $stmt = $pdo->prepare('DELETE FROM may WHERE id=:id;');
    $stmt->execute(['id' => $id]);
    return $stmt->rowCount() > 0;
}

var_dump(xoaMay($pdo, $id));             // Mong đợi: bool(true)
var_dump(xoaMay($pdo, $id));             // Mong đợi: bool(false), vì vừa xóa rồi
echo count(layTatCa($pdo)) . PHP_EOL;    // Mong đợi: 4


/*
CHECKLIST TRƯỚC KHI NỘP
  [ ] Chạy file 2 lần liền, cả 2 lần đều ra đúng "Mong đợi", không có Warning hay Error
  [ ] Câu 2, 3, 4, 5 đều dùng prepare, không nối biến vào câu SQL
  [ ] php/cau-hinh.php không có trên GitHub, chỉ có cau-hinh.mau.php (không có mật khẩu)
  [ ] Mỗi câu 1 commit, làm trên nhánh bai-31, nộp bằng PR

Kẹt ở bước kết nối:
  "Access denied"        sai user hoặc mật khẩu trong cau-hinh.php
  "Connection refused"   MySQL chưa chạy
  "Unknown database"     chưa chạy file bai31-du-lieu.sql
  "could not find driver"   PHP chưa bật pdo_mysql, gõ php -m để xem danh sách
*/
