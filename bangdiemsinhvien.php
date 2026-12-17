<?php
// Mảng 5 sinh viên
$students = [
    ["name" => "Nguyễn Thị Thùy Anh",  "class" => "CNTT2025B", "a11" => 9, "a12" => 8, "a2" => 8.5],
    ["name" => "Phùng Thị Hà Giang",  "class" => "CNTT2025B", "a11" => 7, "a12" => 6, "a2" => 7],
    ["name" => "Nguyễn Hương Giang",   "class" => "CNTT2025A", "a11" => 5, "a12" => 6, "a2" => 5.5],
    ["name" => "Lê Thị Huyền Trang",  "class" => "CNTT2025A", "a11" => 4, "a12" => 5, "a2" => 3],
    ["name" => "Nguyễn Thị Ngọc Lan",   "class" => "CNTT2025A", "a11" => 8, "a12" => 8, "a2" => 8],
];
// Hàm tính điểm tổng kết: A11 30%, A12 30%, A2 40%
function tinhTongKet($a11, $a12, $a2)
{
    // Làm tròn để tránh sai số số thực (ví dụ 7.999999 thay vì 8)
    return round($a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4, 2);
}

// Hàm phân loại
function phanLoai($diem)
{
    if ($diem >= 8) return "Giỏi";
    if ($diem >= 6.5) return "Khá";
    if ($diem >= 5) return "Trung bình";
    return "Yếu"; // đề không nêu mức dưới 5
}

// Mã hóa dữ liệu trước khi in ra HTML
function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// Xử lý form
$input  = ["name" => "", "class" => "", "a11" => "", "a12" => "", "a2" => ""];
$errors = [];
$result = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($input as $key => $value) {
        $raw = $_POST[$key] ?? "";
        $input[$key] = is_string($raw) ? trim($raw) : "";
    }

    if ($input["name"] === "")  $errors[] = "Vui lòng nhập họ tên.";
    if ($input["class"] === "") $errors[] = "Vui lòng nhập lớp.";

    $scores = [];
    foreach (["a11", "a12", "a2"] as $key) {
        $number = str_replace(",", ".", $input[$key]); // cho phép nhập 7,5
        if (!is_numeric($number) || $number < 0 || $number > 10) {
            $errors[] = "Điểm " . strtoupper($key) . " phải là số từ 0 đến 10.";
        } else {
            $scores[$key] = (float) $number;
        }
    }

    if (empty($errors)) {
        $total  = tinhTongKet($scores["a11"], $scores["a12"], $scores["a2"]);
        $result = ["name" => $input["name"], "total" => $total, "rank" => phanLoai($total)];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid rgb(64, 156, 174); padding: 6px 12px; }
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Yêu cầu 1: Danh sách sinh viên</h2>
    <table>
        <tr>
            <th>Tên</th><th>Lớp</th><th>A11</th><th>A12</th><th>A2</th>
            <th>Tổng kết</th><th>Phân loại</th>
        </tr>
        <?php foreach ($students as $s): ?>
            <?php $total = tinhTongKet($s["a11"], $s["a12"], $s["a2"]); ?>
            <tr>
                <td><?= e($s["name"]) ?></td>
                <td><?= e($s["class"]) ?></td>
                <td><?= $s["a11"] ?></td>
                <td><?= $s["a12"] ?></td>
                <td><?= $s["a2"] ?></td>
                <td><?= $total ?></td>
                <td><?= phanLoai($total) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <p>Họ tên: <input type="text" name="name" value="<?= e($input["name"]) ?>"></p>
        <p>Lớp: <input type="text" name="class" value="<?= e($input["class"]) ?>"></p>
        <p>Điểm A11: <input type="text" name="a11" value="<?= e($input["a11"]) ?>"></p>
        <p>Điểm A12: <input type="text" name="a12" value="<?= e($input["a12"]) ?>"></p>
        <p>Điểm A2: <input type="text" name="a2" value="<?= e($input["a2"]) ?>"></p>
        <button type="submit">Xem kết quả</button>
    </form>

    <?php if ($result !== null): ?>
        <h3>Kết quả</h3>
        <p>Tên: <?= e($result["name"]) ?></p>
        <p>Điểm tổng kết: <?= $result["total"] ?></p>
        <p>Phân loại: <?= $result["rank"] ?></p>
    <?php endif; ?>
</body>
</html>