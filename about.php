<?php
$hoTen = "Nguyễn Thị Thùy Anh";
$mssv = "225001971";
$lop = "CNTT2025B";
$email = "thuyanguyen0507@gmail.com";
$github = "https://github.com/thuyanguyen0507-png";
$gioiThieu = "Mình là sinh viên CNTT, đang học lập trình web với PHP và MySQL.";

$vaiTro = [
    "Khách" => "Xem và tìm bài viết.",
    "Tác giả" => "Tạo, lưu nháp và sửa bài của mình.",
    "Biên tập viên" => "Duyệt, từ chối hoặc xuất bản bài.",
    "Admin" => "Quản lý tài khoản, chuyên mục, nội dung và ẩn bình luận vi phạm.",
];

$chucNang = [
    "Thêm, xem, sửa, xóa chuyên mục, bài viết và thẻ",
    "Quy trình: nháp → chờ duyệt → đã đăng hoặc từ chối",
    "Trang chủ, danh mục, chi tiết bài viết và tìm kiếm",
    "Bình luận có trạng thái chờ duyệt, hiển thị, ẩn",
    "Tải ảnh đại diện, kiểm tra loại và kích thước",
    "Tìm kiếm nhanh hoặc duyệt bình luận bằng Fetch API (JSON)",
];

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giới thiệu - <?= e($hoTen) ?></title>
    <style>
        body { font-family: "Segoe UI", Arial, sans-serif; max-width: 720px; margin: 0 auto; padding: 24px 16px; line-height: 1.6; color: #1c2b36; background: #fff; }
        header { border-bottom: 3px solid #0a7d3e; }
        h1, h2 { color: #0a7d3e; }
        .duan { background: #eaf3fa; padding: 4px 20px; border-radius: 6px; }
        a { color: #0b5c99; }
    </style>
</head>
<body>
    <header>
        <h1><?= e($hoTen) ?></h1>
        <p>MSSV: <?= e($mssv) ?><br>Lớp: <?= e($lop) ?><br>
           Email: <?= e($email) ?><br>
           GitHub: <a href="<?= e($github) ?>"><?= e($github) ?></a></p>
    </header>

    <h2>Về bản thân</h2>
    <p><?= e($gioiThieu) ?></p>

    <h2>Dự án lập trình web</h2>
    <section class="duan">
        <h3>Website tin tức/blog có trang quản trị</h3>
        <p><b>Trạng thái:</b> Đang thực hiện</p>
        <p>Cổng tin tức nhỏ cho khoa hoặc câu lạc bộ: tác giả viết bài,
           biên tập viên duyệt, khách đọc và bình luận.</p>
        <p><b>Công nghệ:</b> PHP, MySQL, PDO, mô hình MVC, HTML, CSS, JavaScript</p>

        <h4>Vai trò người dùng</h4>
        <ul>
            <?php foreach ($vaiTro as $ten => $moTa): ?>
                <li><b><?= e($ten) ?>:</b> <?= e($moTa) ?></li>
            <?php endforeach; ?>
        </ul>

        <h4>Chức năng dự kiến</h4>
        <ul>
            <?php foreach ($chucNang as $cn): ?>
                <li><?= e($cn) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
</body>
</html>