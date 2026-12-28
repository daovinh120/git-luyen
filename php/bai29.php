<?php
declare(strict_types=1);

/*
BÀI 29: FORM THÊM MÁY ($_POST VÀ KIỂM TRA DỮ LIỆU)

Tên file: php/bai29.php, làm trên nhánh bai-29.
Chạy (đứng ở thư mục git-luyen):   php -S localhost:8000 -t php
Rồi mở:                            http://localhost:8000/bai29.php

GET và POST khác nhau chỗ nào:
  GET    dữ liệu nằm trên URL, dùng để XEM hoặc LỌC (bài 28)
  POST   dữ liệu gửi kèm bên trong, không hiện trên URL, dùng để THÊM, SỬA, XÓA

Đồ nghề mới:
  $_POST                              giống $_GET nhưng cho form method="post".
                                      Mọi giá trị trong đó đều là CHUỖI, kể cả ô nhập số.
  $_SERVER['REQUEST_METHOD']          'GET' khi mở trang, 'POST' khi bấm gửi form
  ctype_digit('700')                  => true   (chuỗi chỉ gồm chữ số 0-9)
  ctype_digit('-5'), ctype_digit('1.5'), ctype_digit('')    => đều false
  in_array('A', ['A', 'B'], true)     => true   (có nằm trong mảng không, so sánh như ===)

Vì sao phải kiểm tra ở PHP dù form đã có thể chặn bằng required hay JS:
người dùng tắt được JS và sửa được HTML, nên chỉ kiểm tra ở server mới chắc chắn.
*/

// Dữ liệu và hàm e() cho sẵn (không sửa)
$dsMay = [
    ['id' => 1, 'ten' => 'May tien 1', 'gio_chay' => 1200, 'xuong' => 'A'],
    ['id' => 2, 'ten' => 'May phay 1', 'gio_chay' => 800, 'xuong' => 'B'],
    ['id' => 3, 'ten' => 'May khoan 1', 'gio_chay' => 400, 'xuong' => 'C'],
];

function e(string $chuoi): string
{
    return htmlspecialchars($chuoi);
}


// Câu 1: layDuLieu(array $post): array
// Đầu vào: mảng $_POST. Đầu ra: mảng luôn đủ 3 khóa 'ten', 'gio_chay', 'xuong'.
// Cả 3 đều là chuỗi đã bỏ khoảng trắng 2 đầu. Thiếu khóa nào thì khóa đó là ''.
// Riêng 'xuong' thì viết hoa.
// Ví dụ: layDuLieu(['ten' => ' May han 1 ', 'xuong' => 'b'])
//        => ['ten' => 'May han 1', 'gio_chay' => '', 'xuong' => 'B']
// Viết hàm ở đây:
function layDuLieu(array $post): array {
    $result = [];
    $result['ten'] = trim($post['ten'] ?? '');
    $result['gio_chay'] = ($post['gio_chay'] ?? '');
    $result['xuong'] = trim(strtoupper($post['xuong'] ?? ''));
    return $result;
}


// Câu 2: kiemTra(array $duLieu): array
// Đầu vào: kết quả của câu 1. Đầu ra: mảng lỗi, khóa là tên ô, giá trị là câu báo lỗi.
// Không có lỗi thì trả về []. Nhiều ô sai thì báo đủ các ô, không dừng ở ô đầu tiên.
//   'ten'       rỗng                               => 'Chưa nhập tên máy'
//   'gio_chay'  không phải số nguyên từ 0 trở lên  => 'Giờ chạy phải là số nguyên từ 0 trở lên'
//               (ô rỗng cũng báo câu này, còn '0' là hợp lệ)
//   'xuong'     không phải A, B, C                 => 'Xưởng phải là A, B hoặc C'
// Ví dụ: kiemTra(['ten' => '', 'gio_chay' => '10', 'xuong' => 'A'])
//        => ['ten' => 'Chưa nhập tên máy']
// Viết hàm ở đây:
function kiemTra(array $duLieu): array {
    $errors = [];

    if ($duLieu['ten'] === '') {
        $errors['ten'] = 'Chưa nhập tên máy';
    }

    if (! ctype_digit($duLieu['gio_chay'])) {
        $errors['gio_chay'] = 'Giờ chạy phải là số nguyên từ 0 trở lên';
    }

    if (! in_array($duLieu['gio_chay'], ['A', 'B', 'C'], true)) {
        $errors['gio_chay'] = 'Xưởng phải là A, B hoặc C';
    }
    
    return $errors;
}


// Câu 3: themMay(array $ds, array $duLieu): array
// Đầu vào: danh sách máy và dữ liệu đã kiểm tra xong. Đầu ra: danh sách có thêm máy mới ở cuối.
//   - 'id' là số máy hiện có cộng 1
//   - 'gio_chay' phải đổi sang số nguyên
// Ví dụ: themMay($dsMay, ['ten' => 'May han 1', 'gio_chay' => '0', 'xuong' => 'B'])
//        => 4 máy, máy cuối là ['id' => 4, 'ten' => 'May han 1', 'gio_chay' => 0, 'xuong' => 'B']
// Viết hàm ở đây:
function themMay(array $ds, array $duLieu): array {
    $duLieu['gio_chay'] = (int) $duLieu['gio_chay'];
    $ds[] = ['id' => count($ds) + 1, ...$duLieu];
    return $ds;
}


// Câu 4: xử lý khi bấm gửi form
// 3 biến dưới đây cho sẵn, phần HTML sẽ dùng.
$duLieu = ['ten' => '', 'gio_chay' => '', 'xuong' => ''];   // chữ đang nằm trong 3 ô nhập
$loi = [];                                                  // mảng lỗi
$thongBao = '';                                             // câu báo thành công

// Nếu REQUEST_METHOD là 'POST' thì làm lần lượt:
//   1. Lấy dữ liệu bằng layDuLieu, gán vào $duLieu
//   2. Kiểm tra bằng kiemTra, gán vào $loi
//   3. Nếu không có lỗi: thêm máy vào $dsMay, gán $thongBao = 'Đã thêm máy: ' nối với tên máy,
//      rồi đưa 3 ô trong $duLieu về '' để form trống lại
// Viết code ở đây:
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $duLieu = layDuLieu($_POST);
    $loi = kiemTra($duLieu);
    if (count($loi) === 0) {
        $dsMay = themMay($dsMay, $duLieu);
        $thongBao = 'Đã thêm máy: ' . $duLieu['ten'];
        $duLieu = ['ten' => '', 'gio_chay' => '', 'xuong' => ''];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm máy</title>
    <style>
        .loi { color: red; }
        .thanh-cong { color: green; }
    </style>
</head>
<body>
    <h1>Thêm máy</h1>

    <?php
    // Câu 5: form thêm máy
    // - Có $thongBao thì hiện trong thẻ p class="thanh-cong". Nhớ bọc e().
    // - Form method="post", 3 ô type="text" có name là ten, gio_chay, xuong, và nút "Thêm".
    // - Mỗi ô có label bấm vào được: for của label phải trùng id của input.
    // - Nhập sai thì ô vẫn giữ chữ vừa gõ (value lấy từ $duLieu, nhớ bọc e()).
    // - Ô nào có lỗi thì hiện câu lỗi ngay dưới ô đó, trong thẻ p class="loi".
    // Viết HTML ngay dưới dòng đóng thẻ PHP này:
    ?>
    <?php if (isset($thongBao)) : ?>
        <p class="thanh-cong"><?php echo e($thongBao); ?></p>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <div class="form-group">
            <label for="ten">Tên</label>
            <input type="text" id="ten" name="ten" value="<?php echo isset($loi['ten']) ? e($duLieu['ten']) : ''; ?>"/>
            <?php if (isset($loi['ten'])) : ?>
                <p class="loi"><?php echo e($loi['ten']); ?></p>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="gio_chay">Giờ chạy</label>
            <input type="text" id="gio_chay" name="gio_chay" value="<?php echo isset($loi['gio_chay']) ? e($duLieu['gio_chay']) : ''; ?>"/>
            <?php if (isset($loi['gio_chay'])) : ?>
                <p class="loi"><?php echo e($loi['gio_chay']); ?></p>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="xuong">Xưởng</label>
            <input type="text" id="xuong" name="xuong" value="<?php echo isset($loi['xuong']) ? e($duLieu['xuong']) : ''; ?>"/>
            <?php if (isset($loi['xuong'])) : ?>
                <p class="loi"><?php echo e($loi['xuong']); ?></p>
            <?php endif; ?>
        </div>
        <button type="submit">Thêm</button>
    </form>


    <!-- Bảng cho sẵn (không sửa) -->
    <p>Có <?= count($dsMay) ?> máy</p>
    <table>
        <thead>
            <tr><th>ID</th><th>Tên</th><th>Giờ chạy</th><th>Xưởng</th></tr>
        </thead>
        <tbody>
            <?php foreach ($dsMay as $may): ?>
                <tr>
                    <td><?= $may['id'] ?></td>
                    <td><?= e($may['ten']) ?></td>
                    <td><?= $may['gio_chay'] ?></td>
                    <td><?= e($may['xuong']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
<?php
/*
CHECKLIST: thử từng trường hợp trên trình duyệt
  [ ] Mở trang                       3 máy, 3 ô trống, không có lỗi đỏ, không có Warning
  [ ] Bấm Thêm khi 3 ô trống         hiện đủ 3 câu lỗi, vẫn 3 máy
  [ ] May han 1 / 0 / b              "Đã thêm máy: May han 1", có 4 máy, xưởng hiện B, 3 ô trống lại
  [ ] May han 1 / -5 / B             chỉ lỗi ở ô giờ chạy, ô tên vẫn giữ "May han 1"
  [ ] May han 1 / 1.5 / B            chỉ lỗi ở ô giờ chạy
  [ ] May han 1 / 10 / D             chỉ lỗi ở ô xưởng
  [ ] <b>May</b> / 10 / A            tên hiện đúng chữ <b>May</b>, không in đậm

Thêm xong, bấm vào thanh địa chỉ rồi Enter thì máy mới biến mất: đúng, không phải lỗi.
Mỗi lần mở trang, PHP chạy lại từ đầu và $dsMay lại là 3 máy. Bài 30 sẽ học cách giữ lại.

NỘP BÀI
  [ ] Mỗi câu 1 commit, làm trên nhánh bai-29, nộp bằng PR
*/
