<?php
declare(strict_types=1);

// BÀI 27: CHUỖI VÀ MẢNG CÓ KHÓA
// Chạy: php php/bai27.php   (đứng ở thư mục git-luyen)
//
// Cách làm giống bài 26: mỗi câu 1 hàm, bỏ dấu // ở các dòng chạy thử, xong thì commit.
// Hàm chỉ RETURN, không echo bên trong hàm.
//
// Đồ nghề mới của bài này:
//   trim('  abc ')             => 'abc'              (bỏ khoảng trắng 2 đầu)
//   strtolower('ABC')          => 'abc'              (về chữ thường)
//   ucfirst('abc')             => 'Abc'              (viết hoa chữ đầu)
//   explode(',', 'x,y')        => ['x', 'y']         (cắt chuỗi thành mảng, giống split của JS)
//   implode(' - ', ['x','y'])  => 'x - y'            (ghép mảng thành chuỗi, giống join của JS)
//   (int) '700'                => 700                (đổi chuỗi thành số nguyên)
//
// Mảng có khóa tự đặt:
//   $gia = [];
//   $gia['oc'] = 500;                                (thêm khóa 'oc')
//   foreach ($gia as $khoa => $giaTri) { ... }       (lấy cả khóa lẫn giá trị)
//   $gia['bulong'] ?? 0                              (chưa có khóa 'bulong' thì lấy 0)
//
// Đọc một khóa chưa có mà không dùng ?? thì PHP báo: Warning: Undefined array key.

// Dữ liệu (không sửa), giống bài 26
$dsMay = [
    ['id' => 1, 'ten' => 'May tien 1', 'gio_chay' => 1200, 'xuong' => 'A'],
    ['id' => 2, 'ten' => 'May tien 2', 'gio_chay' => 2500, 'xuong' => 'A'],
    ['id' => 3, 'ten' => 'May phay 1', 'gio_chay' => 800, 'xuong' => 'B'],
    ['id' => 4, 'ten' => 'May phay 2', 'gio_chay' => 3100, 'xuong' => 'B'],
    ['id' => 5, 'ten' => 'May khoan 1', 'gio_chay' => 400, 'xuong' => 'C'],
    ['id' => 6, 'ten' => 'May mai 1', 'gio_chay' => 1000, 'xuong' => 'A'],
];


// Câu 1: chuanHoaTen(string $ten): string
// Đầu vào: tên máy gõ lộn xộn (không dấu). Đầu ra: bỏ khoảng trắng 2 đầu,
// chữ đầu tiên viết hoa, các chữ còn lại viết thường.
// Viết hàm ở đây:
function chuanHoaTen(string $ten): string {
  $ten = trim($ten);
  $ten = strtolower($ten);
  $ten = ucfirst($ten);
  return $ten;
}

echo chuanHoaTen('  may TIEN 1 ') . PHP_EOL;   // Mong đợi: May tien 1
echo chuanHoaTen('MAY HAN 2') . PHP_EOL;       // Mong đợi: May han 2


// Câu 2: tachDong(string $dong): array
// Đầu vào: chuỗi dạng "ten;gio_chay;xuong" (luôn đủ 3 phần).
// Đầu ra: mảng có 3 khóa 'ten', 'gio_chay', 'xuong'.
//   - 'ten' được chuẩn hóa bằng hàm ở câu 1
//   - 'gio_chay' phải là số nguyên, không phải chuỗi
// Viết hàm ở đây:
function tachDong(string $dong): array {
  [$ten, $gio_chay, $xuong] = explode(';', $dong);
  $ten = chuanHoaTen($ten);
  $gio_chay = (int) $gio_chay;
  return ['ten' => $ten, 'gio_chay' => $gio_chay, 'xuong' => $xuong];
}

var_dump(tachDong(' may HAN 1;700;B'));
// Mong đợi:
//   array(3) {
//     ["ten"]=>
//     string(9) "May han 1"
//     ["gio_chay"]=>
//     int(700)
//     ["xuong"]=>
//     string(1) "B"
//   }


// Câu 3: demTheoXuong(array $ds): array
// Đầu vào: danh sách máy. Đầu ra: mảng có khóa là tên xưởng, giá trị là số máy.
// Giống COUNT(*) ... GROUP BY xuong bên SQL. Danh sách rỗng thì trả về [].
// Dùng foreach và ??.
// Viết hàm ở đây:
function demTheoXuong(array $ds): array {
  $result = [];
  foreach ($ds as $may) {
    $result[$may['xuong']] = $result[$may['xuong']] ?? 0;
    $result[$may['xuong']]++;
  }

  return $result;
}

print_r(demTheoXuong($dsMay));
// Mong đợi:
//   Array
//   (
//       [A] => 3
//       [B] => 2
//       [C] => 1
//   )
echo count(demTheoXuong([])) . PHP_EOL;   // Mong đợi: 0


// Câu 4: tongGioTheoXuong(array $ds): array
// Đầu vào: danh sách máy. Đầu ra: mảng có khóa là tên xưởng, giá trị là tổng gio_chay.
// Giống SUM(gio_chay) ... GROUP BY xuong. Danh sách rỗng thì trả về [].
// Viết hàm ở đây:
function tongGioTheoXuong(array $ds): array {
  $result = [];
  foreach ($ds as $may) {
   $result[$may['xuong']] = $result[$may['xuong']] ?? 0;
   $result[$may['xuong']] += $may['gio_chay'];
  }
  return $result;
}

print_r(tongGioTheoXuong($dsMay));
// Mong đợi:
//   Array
//   (
//       [A] => 4700
//       [B] => 3900
//       [C] => 400
//   )
echo count(tongGioTheoXuong([])) . PHP_EOL;   // Mong đợi: 0


// Câu 5: taoBaoCao(array $tong): string
// Đầu vào: mảng kết quả của câu 4. Đầu ra: 1 chuỗi, mỗi xưởng dạng "Xuong A: 4700 gio",
// các xưởng cách nhau bằng " | ". Mảng rỗng thì trả về "Chua co du lieu".
// Dùng foreach lấy cả khóa lẫn giá trị, rồi implode. Cuối chuỗi không được thừa " | ".
// Viết hàm ở đây:
function taoBaoCao(array $tong): string {
  $texts = [];
  foreach ($tong as $xuong => $gio_chay) {
    $texts[] = 'Xuong ' . $xuong . ': ' . $gio_chay . ' gio';
  }

  return count($texts) > 0 ? implode(' | ', $texts) : 'Chua co du lieu';
}

echo taoBaoCao(tongGioTheoXuong($dsMay)) . PHP_EOL;
// Mong đợi: Xuong A: 4700 gio | Xuong B: 3900 gio | Xuong C: 400 gio
echo taoBaoCao([]) . PHP_EOL;   // Mong đợi: Chua co du lieu


// CHECKLIST TRƯỚC KHI NỘP
//   [ ] Cả 5 câu in ra đúng như "Mong đợi", không có Warning hay Error
//   [ ] Giữ dòng declare(strict_types=1), hàm nào cũng ghi kiểu đầu vào và kiểu trả về
//   [ ] Không có echo, print_r hay var_dump bên trong hàm
//   [ ] Mỗi câu 1 commit, làm trên nhánh bai-27, nộp bằng PR
