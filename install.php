<?php
declare(strict_types=1);

$cfg = require __DIR__ . '/app/config/database.php';
$schema = file_get_contents(__DIR__ . '/database/schema.sql');

try {
    $dsn = "mysql:host={$cfg['host']};port={$cfg['port']};charset={$cfg['charset']}";
    $pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->exec($schema);
    echo '<h1>Cài đặt thành công</h1>';
    echo '<p>Database goclang_shop đã được tạo và seed dữ liệu mẫu.</p>';
    echo '<p>Mở trang chủ: <a href="index.php">Góc Lặng Shop</a></p>';
    echo '<p>Admin: admin@goclang.vn / Admin@123</p>';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Cài đặt thất bại</h1><pre>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
}
