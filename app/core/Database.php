<?php
final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $cfg = require __DIR__ . '/../config/database.php';
            $dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['database']};charset={$cfg['charset']}";
            self::$pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            self::ensureDefaultUsers();
            self::ensureVietnameseSeedData();
        }
        return self::$pdo;
    }

    private static function ensureDefaultUsers(): void
    {
        try {
            $count = self::$pdo->query("SHOW TABLES LIKE 'users'")->rowCount();
            if ($count === 0) {
                return;
            }

            $users = [
                ['Quản Trị Viên', 'admin@goclang.vn', '0900000000', 'Admin@123', 'admin'],
                ['Khách Hàng Mẫu', 'user@goclang.vn', '0912345678', 'User@123', 'user'],
            ];

            foreach ($users as [$name, $email, $phone, $password, $role]) {
                $st = self::$pdo->prepare('SELECT id, password_hash FROM users WHERE email=?');
                $st->execute([$email]);
                $user = $st->fetch();
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if (!$user) {
                    $insert = self::$pdo->prepare('INSERT INTO users(full_name,email,phone,password_hash,role) VALUES(?,?,?,?,?)');
                    $insert->execute([$name, $email, $phone, $hash, $role]);
                } elseif (substr((string)$user['password_hash'], 0, 10) === '__DEFAULT_') {
                    $update = self::$pdo->prepare('UPDATE users SET full_name=?, password_hash=? WHERE id=?');
                    $update->execute([$name, $hash, $user['id']]);
                }
            }
        } catch (Throwable) {
            // Database may not be imported yet; normal pages will show the real PDO error later.
        }
    }

    private static function ensureVietnameseSeedData(): void
    {
        try {
            if (self::$pdo->query("SHOW TABLES LIKE 'products'")->rowCount() === 0) {
                return;
            }

            $categories = [
                'Tra & Thao Moc' => 'Trà & Thảo Mộc',
                'Ca Phe' => 'Cà Phê',
                'Banh Sang' => 'Bánh Sáng',
            ];
            $st = self::$pdo->prepare('UPDATE categories SET name=? WHERE name=?');
            foreach ($categories as $old => $new) {
                $st->execute([$new, $old]);
            }

            $products = [
                'Tra Hoa Cuc Mat Ong' => ['Trà Hoa Cúc Mật Ong', 'Hoa cúc hữu cơ dịu nhẹ, pha cùng mật ong rừng địa phương và chút vani.'],
                'Tra Hoa Atiso Do' => ['Trà Hoa Atiso Đỏ', 'Cánh atiso đỏ giàu vitamin, hương thơm thanh nhẹ và màu sắc ấm áp.'],
                'Earl Grey Hoang Gia' => ['Earl Grey Hoàng Gia', 'Trà đen ướp tinh dầu bergamot, cổ điển và tinh tế.'],
                'Tra Lai Ngoc Chau' => ['Trà Lài Ngọc Châu', 'Trà xanh cuộn tay ướp hoa lài tươi, hương dịu mà sâu.'],
                'Ca Phe Trung Ha Noi' => ['Cà Phê Trứng Hà Nội', 'Robusta đậm đà phủ lớp trứng đánh bông cùng sữa đặc.'],
                'Espresso Truyen Thong' => ['Espresso Truyền Thống', 'Blend Arabica và Robusta, crema vàng óng, đậm mà không gắt.'],
                'Cold Brew 18 Gio' => ['Cold Brew 18 Giờ', 'Ủ lạnh 18 tiếng, vị mượt, ít đắng, thoảng hương chocolate.'],
                'Latte Nhung' => ['Latte Nhung', 'Sữa tươi đánh bọt mịn như nhung rót trên espresso.'],
                'Croissant Hanh Nhan' => ['Croissant Hạnh Nhân', 'Nướng hai lần, nhân kem hạnh nhân, giòn tan và thơm lừng.'],
                'Banh Trai Cay Mua' => ['Bánh Trái Cây Mùa', 'Mứt trái cây theo mùa trên nền bánh ngàn lớp và kem trứng vani.'],
                'Banh Mi Chua Va Mut' => ['Bánh Mì Chua Và Mứt', 'Bánh mì chua thủ công nướng vàng, ăn kèm bơ lên men và mứt dâu.'],
            ];
            $st = self::$pdo->prepare('UPDATE products SET name=?, description=? WHERE name=?');
            foreach ($products as $old => [$name, $description]) {
                $st->execute([$name, $description, $old]);
            }
        } catch (Throwable) {
            // Existing installations may still be mid-import; skip seed polish until the next request.
        }
    }
}
