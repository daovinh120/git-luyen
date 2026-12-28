<?php
declare(strict_types=1);

/*
BÀI 28: TRANG WEB ĐẦU TIÊN BẰNG PHP (form + $_GET)

Chạy (đứng ở thư mục git-luyen):   php -S localhost:8000 -t php
Rồi mở trình duyệt:                http://localhost:8000/bai28.php
Dừng server: Ctrl + C. Sửa file xong chỉ cần F5, không phải chạy lại lệnh.

PHP chạy trên server khác JS ở chỗ nào:
  1. Trình duyệt gửi yêu cầu, ví dụ /bai28.php?xuong=A
  2. PHP chạy file từ trên xuống dưới, ghép ra HTML hoàn chỉnh
  3. Trình duyệt chỉ nhận HTML. Bấm "Xem nguồn trang" sẽ không thấy code PHP.

Đồ nghề mới:
  $_GET                      mảng có khóa, chứa phần sau dấu ? trên URL
                             /bai28.php?xuong=A  =>  $_GET là ['xuong' => 'A']
                             /bai28.php          =>  $_GET là []
  strtoupper('abc')          => 'ABC'
  htmlspecialchars('<b>')    => '&lt;b&gt;'  (trình duyệt hiện đúng chữ <b>, không coi là thẻ)

Viết PHP xen trong HTML:
  <?= $x ?>                                        in $x ra (viết gọn của echo)
  <?php foreach ($ds as $m): ?> ... <?php endforeach; ?>
  <?php if ($a > 0): ?> ... <?php else: ?> ... <?php endif; ?>

Lưu ý: đừng viết dấu đóng thẻ PHP trong dòng chú thích bắt đầu bằng //, PHP sẽ đóng thẻ thật.
*/

// Dữ liệu (không sửa). Máy số 4 cố ý có thẻ <b> trong tên để thử câu 1.
$dsMay = [
    ['id' => 1, 'ten' => 'May tien 1', 'gio_chay' => 1200, 'xuong' => 'A'],
    ['id' => 2, 'ten' => 'May tien 2', 'gio_chay' => 2500, 'xuong' => 'A'],
    ['id' => 3, 'ten' => 'May phay 1', 'gio_chay' => 800, 'xuong' => 'B'],
    ['id' => 4, 'ten' => 'May <b>han</b> 1', 'gio_chay' => 400, 'xuong' => 'C'],
];


// Câu 1: e(string $chuoi): string
// Đầu vào: chuỗi bất kỳ. Đầu ra: chuỗi đã qua htmlspecialchars.
// Ví dụ: e('May <b>han</b> 1') => 'May &lt;b&gt;han&lt;/b&gt; 1'
// Từ đây, chuỗi nào in ra HTML ở câu 4 và 5 cũng phải bọc trong e(...).
// Viết hàm ở đây:
function e(string $chuoi): string {
  $chuoi = trim($chuoi);
  $chuoi = htmlspecialchars($chuoi);
  return $chuoi;
}

// Câu 2: layXuong(array $query): string
// Đầu vào: mảng $_GET. Đầu ra: tên xưởng, bỏ khoảng trắng 2 đầu và viết hoa.
// Không có khóa 'xuong' thì trả về chuỗi rỗng '' (không được có Warning).
// Ví dụ: layXuong(['xuong' => ' a ']) => 'A'
//        layXuong([])                 => ''
// Viết hàm ở đây:
function layXuong(array $query): string {
  if (! isset($query['xuong'])) return '';

  $xuong = trim($query['xuong']);
  $xuong = strtoupper($xuong);
  return $xuong;
}

// Câu 3: locMay(array $ds, string $xuong): array
// Đầu vào: danh sách máy và tên xưởng. Đầu ra: các máy thuộc xưởng đó.
// $xuong là '' thì trả về cả danh sách. Không có máy nào thì trả về [].
// Ví dụ: locMay($dsMay, 'A') => 2 máy, locMay($dsMay, '') => 4 máy, locMay($dsMay, 'Z') => []
// Viết hàm ở đây:
function locMay(array $ds, string $xuong): array {
  $xuong = trim($xuong);
  if ($xuong === '') return $ds;

  $result = [];
  foreach ($ds as $may) {
    if ($may['xuong'] === $xuong) {
      $result[] = $may;
    }
  }

  return $result;
}

// Xong câu 1, 2, 3 thì bỏ dấu // ở 2 dòng dưới, phần HTML sẽ dùng 2 biến này.
$xuong = layXuong($_GET);
$dsHien = locMay($dsMay, $xuong);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách máy</title>
</head>
<body>
    <h1>Danh sách máy</h1>

    <?php
    // Câu 4: form lọc
    // Form dùng method="get", có label, 1 ô nhập name="xuong" và nút "Lọc".
    // Bấm Lọc xong, ô nhập vẫn giữ chữ vừa tìm (gán vào value, nhớ bọc e()).
    // Viết HTML ngay dưới dòng đóng thẻ PHP này:
    ?>
    <form method="GET" action="<?php echo e($_SERVER['PHP_SELF']); ?>">
      <label for="xuong">Xưởng</label>
      <input type="text" id="xuong"  name="xuong" value="<?php echo e($xuong); ?>"/>
      <button type="submit">Lọc</button>
    </form>


    <?php
    // Câu 5: bảng kết quả
    // - Có máy: hiện dòng "Có 2 máy" (đúng số máy đang hiện), rồi 1 bảng 3 cột: Tên, Giờ chạy, Xưởng.
    // - Không có máy nào: chỉ hiện "Không có máy nào", không hiện bảng.
    // Viết HTML ngay dưới dòng đóng thẻ PHP này:
    ?>
    <div class="result">
      <?php if (count($dsHien) > 0) : ?>
        <p>Có <?= count($dsHien)  ?> máy</p>
        <table>
          <thead>
            <tr>
              <td>Tên</td>
              <td>Giờ chạy</td>
              <td>Xưởng</td>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($dsHien as $may) : ?>
              <tr>
                <td><?php echo e($may['ten']); ?></td>
                <td><?php echo $may['gio_chay']; ?></td>
                <td><?php echo e($may['xuong']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else : ?>
        <p>Không có máy nào</p>
      <?php endif; ?>
    </div>
</body>
</html>
<?php
/*
CHECKLIST: mở từng địa chỉ rồi so kết quả
  [ ] /bai28.php              Có 4 máy, ô nhập trống, không có Warning
  [ ] /bai28.php?xuong=A      Có 2 máy: May tien 1, May tien 2. Ô nhập hiện A
  [ ] Gõ chữ a thường, bấm Lọc    kết quả giống xuong=A
  [ ] /bai28.php?xuong=Z      "Không có máy nào", không có bảng
  [ ] /bai28.php?xuong=C      tên hiện đúng chữ: May <b>han</b> 1 (không in đậm)
  [ ] Gõ "><b>hack</b> vào ô, bấm Lọc    ô nhập hiện lại chữ đó (viết hoa), trang không vỡ

NỘP BÀI
  [ ] Mỗi câu 1 commit, làm trên nhánh bai-28, nộp bằng PR
*/

