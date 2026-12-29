<?php
declare(strict_types=1);
session_start();

/*
BÀI 30: GIỮ DỮ LIỆU GIỮA CÁC LẦN MỞ TRANG ($_SESSION VÀ CHUYỂN TRANG)

Tên file: php/bai30.php, làm trên nhánh bai-30.
Chạy (đứng ở thư mục git-luyen):   php -S localhost:8000 -t php
Rồi mở:                            http://localhost:8000/bai30.php

Bài 29 có 2 vấn đề:
  1. Mở lại trang là máy vừa thêm biến mất, vì PHP chạy lại từ đầu.
  2. Thêm xong bấm F5, trình duyệt hỏi gửi lại form. Bấm đồng ý là gửi thêm lần nữa.

Đồ nghề mới:
  session_start()                 bật session. Phải gọi trước khi in ra bất kỳ chữ nào.
  $_SESSION['dsMay'] = $ds;       cất dữ liệu trên server, lần mở trang sau vẫn còn.
                                  Mỗi trình duyệt có session riêng.
  unset($_SESSION['thongBao'])    xóa 1 khóa khỏi session
  header('Location: bai30.php');  bảo trình duyệt mở lại trang này bằng GET
  exit;                           dừng PHP ngay. Luôn viết liền sau header('Location: ...'),
                                  nếu không code phía dưới vẫn chạy tiếp.

Cách chữa vấn đề 2: xử lý POST xong thì chuyển trang. Trang cuối cùng được mở bằng GET,
nên F5 chỉ mở lại trang, không gửi lại form.
  bấm Thêm -> POST -> cất vào session -> header Location -> GET -> hiện danh sách
*/

// Danh sách ban đầu và hàm e() cho sẵn (không sửa)
const DS_GOC = [
    ['id' => 1, 'ten' => 'May tien 1', 'gio_chay' => 1200, 'xuong' => 'A'],
    ['id' => 2, 'ten' => 'May phay 1', 'gio_chay' => 800, 'xuong' => 'B'],
    ['id' => 3, 'ten' => 'May khoan 1', 'gio_chay' => 400, 'xuong' => 'C'],
];

function e(string $chuoi): string
{
    return htmlspecialchars($chuoi);
}

// Chép 3 hàm layDuLieu, kiemTra, themMay của bài 29 vào đây (nhớ thêm trim cho gio_chay):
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
    }

    if (! ctype_digit($duLieu['gio_chay'])) {
        $errors['gio_chay'] = 'Giờ chạy phải là số nguyên từ 0 trở lên';
    }

    if (! in_array($duLieu['xuong'], ['A', 'B', 'C'], true)) {
        $errors['xuong'] = 'Xưởng phải là A, B hoặc C';
    }
    
    return $errors;
}

function themMay(array $ds, array $duLieu): array {
    $duLieu['gio_chay'] = (int) $duLieu['gio_chay'];
    $ds[] = ['id' => idMoi($ds), ...$duLieu];
    return $ds;
}

// Câu 1: layDsMay(array $session): array
// Đầu vào: mảng $_SESSION. Đầu ra: danh sách máy cất ở khóa 'dsMay'.
// Chưa có khóa đó (lần đầu mở trang) thì trả về DS_GOC.
// Ví dụ: layDsMay([])               => 3 máy trong DS_GOC
//        layDsMay(['dsMay' => []])  => [] (đã xóa hết máy thì danh sách phải rỗng)
// Viết hàm ở đây:
function layDsMay(array $session): array {
    if (! isset($session['dsMay'])) return DS_GOC;

    return $session['dsMay'];
}

// Câu 2: idMoi(array $ds): int
// Đầu vào: danh sách máy. Đầu ra: id lớn nhất đang có, cộng 1. Danh sách rỗng thì trả về 1.
// Vì sao không dùng count + 1 như bài 29: có 3 máy id 1, 2, 3, xóa máy 1 thì còn 2 máy,
// count + 1 ra 3, trùng với máy 3.
// Ví dụ: idMoi(DS_GOC) => 4
//        idMoi([['id' => 2, 'ten' => 'x', 'gio_chay' => 0, 'xuong' => 'A'],
//               ['id' => 3, 'ten' => 'y', 'gio_chay' => 0, 'xuong' => 'A']]) => 4
//        idMoi([]) => 1
// Viết xong thì sửa themMay ở trên để dùng idMoi.
// Viết hàm ở đây:
function idMoi(array $ds): int {
    if (count($ds) === 0) return 1;
    $ids = array_column($ds, 'id');
    $maxId = max($ids);
    return $maxId + 1;
}

// Câu 3: xoaMay(array $ds, int $id): array
// Đầu vào: danh sách máy và id cần xóa. Đầu ra: danh sách không còn máy đó.
// id không có trong danh sách thì trả về danh sách y nguyên.
// Ví dụ: xoaMay(DS_GOC, 2) => 2 máy, id 1 và 3
//        xoaMay(DS_GOC, 99) => đủ 3 máy
// Viết hàm ở đây:
function xoaMay(array $ds, int $id): array {
    $result = [];
    foreach ($ds as $may) {
        if ($may['id'] === $id) continue;
        $result[] = $may;
    }

    return $result;
}


$dsMay = layDsMay($_SESSION);   // Xong câu 1 thì đổi dòng này thành: $dsMay = layDsMay($_SESSION);
$duLieu = ['ten' => '', 'gio_chay' => '', 'xuong' => ''];
$loi = [];

// Câu 4: xử lý khi gửi form
// Trang này có 2 loại form, phân biệt bằng $_POST['hanh_dong'] là 'them' hoặc 'xoa'.
// Nếu REQUEST_METHOD là 'POST':
//   'them': lấy dữ liệu và kiểm tra như bài 29. Không có lỗi thì:
//           - cất danh sách mới vào $_SESSION['dsMay']
//           - $_SESSION['thongBao'] = 'Đã thêm máy: ' nối với tên máy
//           - header Location rồi exit
//           Có lỗi thì KHÔNG chuyển trang, để phần HTML bên dưới hiện lỗi.
//   'xoa':  - lấy id từ $_POST['id'], đổi sang số nguyên
//           - cất danh sách sau khi xóa vào $_SESSION['dsMay']
//           - $_SESSION['thongBao'] = 'Đã xóa máy'
//           - header Location rồi exit
// Viết code ở đây:
if ($_SERVER['REQUEST_METHOD'] === 'POST' 
    && isset($_POST['hanh_dong']) 
    && in_array($_POST['hanh_dong'], ['them', 'xoa'])
) {
    if ($_POST['hanh_dong'] === 'them') {
        $duLieu = layDuLieu($_POST);
        $loi = kiemTra($duLieu);
        if (count($loi) === 0) {
            $_SESSION['dsMay'] = themMay($dsMay, $duLieu);
            $_SESSION['thongBao'] = 'Đã thêm máy: ' . $duLieu['ten'];
            header('Location: bai30.php');
            exit;
        }
    } elseif ($_POST['hanh_dong'] === 'xoa') {
        $id = (int) $_POST['id'] ?? 0;
        $_SESSION['dsMay'] = xoaMay($dsMay, $id);
        $_SESSION['thongBao'] = 'Đã xóa máy';
        header('Location: bai30.php');
        exit;
    }
}

// Thông báo chỉ hiện 1 lần: lấy từ session ra biến, rồi xóa khỏi session (cho sẵn, không sửa).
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

    <!-- Chép form thêm máy của bài 29 vào dưới đây. Trong form thêm 1 ô ẩn:
         type="hidden", name="hanh_dong", value="them" -->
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


    <p>Có <?= count($dsMay) ?> máy</p>
    <table>
        <thead>
            <tr><th>ID</th><th>Tên</th><th>Giờ chạy</th><th>Xưởng</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($dsMay as $may): ?>
                <tr>
                    <td><?= $may['id'] ?></td>
                    <td><?= e($may['ten']) ?></td>
                    <td><?= $may['gio_chay'] ?></td>
                    <td><?= e($may['xuong']) ?></td>
                    <td>
                        <?php
                        // Câu 5: nút Xóa của từng máy
                        // Là 1 form nhỏ method="post", gồm 2 ô ẩn và nút "Xóa":
                        //   name="hanh_dong" có value="xoa"
                        //   name="id" có value là id của máy ở dòng này
                        // Viết HTML ngay dưới dòng đóng thẻ PHP này:
                        ?>
                        <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                            <input type="hidden" name="hanh_dong" value="xoa" />
                            <input type="hidden" name="id" value="<?= $may['id']; ?>" />
                            <button type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
<?php
/*
CHECKLIST: thử theo đúng thứ tự trên trình duyệt
(muốn làm lại từ đầu thì mở cửa sổ ẩn danh mới, session sẽ trống)
  [ ] Mở trang                  3 máy, không có thông báo, không có Warning
  [ ] Thêm May han 1 / 0 / b    "Đã thêm máy: May han 1", 4 máy, máy mới có id 4
  [ ] Bấm F5                    trình duyệt không hỏi gửi lại, vẫn 4 máy, thông báo biến mất
  [ ] Thêm May han 2 / -5 / A   lỗi ở ô giờ chạy, ô tên vẫn giữ chữ, vẫn 4 máy
  [ ] Xóa máy id 1              "Đã xóa máy", còn 3 máy: id 2, 3, 4
  [ ] Thêm May mai 1 / 10 / A   máy mới có id 5, không trùng id 4
  [ ] Xóa hết từng máy          "Có 0 máy", bấm F5 vẫn 0 máy, không quay về 3 máy ban đầu
  [ ] Thêm 1 máy nữa            máy đó có id 1

NỘP BÀI
  [ ] Mỗi câu 1 commit, làm trên nhánh bai-30, nộp bằng PR
*/
