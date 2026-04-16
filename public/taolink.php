<?php
// Đường dẫn thực tế trên hosting (theo cấu trúc thư mục bạn gửi)
$target = '/home/nhlasupi/laravel_core/storage/app/public';

// Đường dẫn link cần tạo trong public_html
$link = '/home/nhlasupi/public_html/storage';

// Xóa liên kết cũ nếu có để tránh lỗi
if (file_exists($link)) {
    if (is_link($link)) {
        unlink($link);
    } else {
        // Nếu nó là thư mục thật, hãy đổi tên nó đi để tạo link
        rename($link, $link . '_backup_' . time());
    }
}

if (symlink($target, $link)) {
    echo "<h1>Symlink created successfully!</h1>";
    echo "<p>Target: $target</p>";
    echo "<p>Link: $link</p>";
    echo "<br><a href='/'>Quay lại trang chủ</a>";
} else {
    echo "<h1>Failed to create symlink.</h1>";
    echo "<p>Hãy kiểm tra lại quyền ghi thư mục của hosting.</p>";
}
