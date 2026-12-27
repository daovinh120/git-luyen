<?php
// Dòng dưới bắt PHP kiểm tra kiểu nghiêm: hàm cần int mà đưa "1200" (chuỗi) là báo lỗi ngay.
declare(strict_types=1);

// BÀI 26: HÀM VÀ MẢNG TRONG PHP
// Chạy: php php/bai26.php   (đứng ở thư mục git-luyen)
//
// Cách làm: mỗi câu viết 1 hàm, rồi bỏ dấu // ở các dòng echo của câu đó và chạy thử.
// Hàm chỉ RETURN, không echo bên trong hàm.
//
// PHP khác JS ở mấy chỗ này:
//   JS: const gio = 5;            PHP: $gio = 5;            (biến luôn có dấu $)
//   JS: may.ten                   PHP: $may['ten']          (mảng có khóa, thay cho object)
//   JS: 'a' + 'b'                 PHP: 'a' . 'b'            (nối chuỗi bằng dấu chấm)
//   JS: for (const m of ds) {}    PHP: foreach ($ds as $m) {}
//   JS: kq.push(m)                PHP: $kq[] = $m;
//   JS: ds.length                 PHP: count($ds)
//   JS: console.log(x)            PHP: echo x . PHP_EOL;    (PHP_EOL là xuống dòng)
//
// Mẫu một hàm có ghi kiểu (int là kiểu đầu vào, ": int" là kiểu trả về):
//   function gapDoi(int $so): int
//   {
//       return $so * 2;
//   }

// Dữ liệu (không sửa), giống 6 máy ở bài 24
$dsMay = [
    ['id' => 1, 'ten' => 'May tien 1', 'gio_chay' => 1200, 'xuong' => 'A'],
    ['id' => 2, 'ten' => 'May tien 2', 'gio_chay' => 2500, 'xuong' => 'A'],
    ['id' => 3, 'ten' => 'May phay 1', 'gio_chay' => 800, 'xuong' => 'B'],
    ['id' => 4, 'ten' => 'May phay 2', 'gio_chay' => 3100, 'xuong' => 'B'],
    ['id' => 5, 'ten' => 'May khoan 1', 'gio_chay' => 400, 'xuong' => 'C'],
    ['id' => 6, 'ten' => 'May mai 1', 'gio_chay' => 1000, 'xuong' => 'A'],
];


// Câu 1: moTaMay(array $may): string
// Đầu vào: 1 máy. Đầu ra: chuỗi dạng "ten: gio_chay gio".
// Viết hàm ở đây:
function moTaMay(array $may): string {
  if (! isset($may['ten']) || ! isset($may['gio_chay'])) return '';
  return $may['ten'] . ': ' . $may['gio_chay'] . ' gio';
}

echo moTaMay($dsMay[0]) . PHP_EOL;   // Mong đợi: May tien 1: 1200 gio
echo moTaMay($dsMay[4]) . PHP_EOL;   // Mong đợi: May khoan 1: 400 gio


// Câu 2: canBaoTri(int $gioChay): bool
// Đầu vào: số giờ chạy. Đầu ra: true nếu từ 1000 giờ trở lên, còn lại false.
// Viết hàm ở đây:
function canBaoTri(int $gioChay): bool {
  return $gioChay >= 1000;
}

// var_dump in cả kiểu lẫn giá trị. Dùng nó ở đây vì echo false không hiện gì cả.
var_dump(canBaoTri(999));    // Mong đợi: bool(false)
var_dump(canBaoTri(1000));   // Mong đợi: bool(true)
var_dump(canBaoTri(3100));   // Mong đợi: bool(true)


// Câu 3: tongGio(array $ds): int
// Đầu vào: danh sách máy. Đầu ra: tổng gio_chay. Danh sách rỗng thì ra 0.
// Dùng foreach.
// Viết hàm ở đây:
function tongGio(array $ds): int {
  if (count($ds) < 1) return 0;

  $tongGioChay = 0;
  foreach ($ds as $may) {
    $tongGioChay += $may['gio_chay'];  
  }

  return $tongGioChay;
}

echo tongGio($dsMay) . PHP_EOL;   // Mong đợi: 9000
echo tongGio([]) . PHP_EOL;       // Mong đợi: 0


// Câu 4: locTheoXuong(array $ds, string $xuong): array
// Đầu vào: danh sách máy và tên xưởng. Đầu ra: mảng gồm các máy thuộc xưởng đó.
// Không có máy nào thì trả về mảng rỗng []. Dùng foreach + if.
// Viết hàm ở đây:
function locTheoXuong(array $ds, string $xuong): array {
  if (count($ds) < 1) return [];

  $ds_may = [];
  foreach ($ds as $may) {
    if ($may['xuong'] === $xuong) {
      $ds_may[] = $may;
    }
  }
  return $ds_may;
}

foreach (locTheoXuong($dsMay, 'A') as $may) {
  echo moTaMay($may) . PHP_EOL;
}
// Mong đợi 3 dòng:
//   May tien 1: 1200 gio
//   May tien 2: 2500 gio
//   May mai 1: 1000 gio
echo count(locTheoXuong($dsMay, 'D')) . PHP_EOL;   // Mong đợi: 0


// Câu 5: timMay(array $ds, int $id): ?array
// Đầu vào: danh sách máy và id. Đầu ra: máy có id đó, không tìm thấy thì trả về null.
// Dấu ? trước array nghĩa là "mảng hoặc null".
// Viết hàm ở đây:
function timMay(array $ds, int $id): ?array {
  return array_find($ds, function (array $may) use ($id) {
    return $may['id'] === $id;
  });
}

echo timMay($dsMay, 4)['ten'] . PHP_EOL;   // Mong đợi: May phay 2
var_dump(timMay($dsMay, 99));              // Mong đợi: NULL
