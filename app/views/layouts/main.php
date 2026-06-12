<?php $title = $title ?? 'Góc Lặng'; ?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Góc Lặng Cafe phục vụ cafe, trà thủ công và bánh nhẹ trong một không gian ấm áp giữa TP.HCM.">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="Thưởng thức hương vị thủ công và giữ lại nhịp chậm của Góc Lặng.">
    <meta property="og:image" content="<?= e($og_image ?? 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?q=80&w=1200&auto=format&fit=crop') ?>">
    <title><?= e($title) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Be+Vietnam+Pro:wght@400;500;700&display=swap" rel="stylesheet">
    <?php $styleVersion = is_file(__DIR__ . '/../../../public/css/style.css') ? filemtime(__DIR__ . '/../../../public/css/style.css') : time(); ?>
    <link rel="stylesheet" href="<?= url('public/css/style.css') ?>?v=<?= $styleVersion ?>">
</head>
<body>
<header class="topbar">
    <button class="menu-toggle" type="button" aria-label="Mở menu" aria-expanded="false">
        <span></span><span></span><span></span>
    </button>
    <a class="brand" href="<?= url('') ?>"><span>Góc Lặng</span><small>Cafe & thủ công</small></a>
    <nav>
        <a href="<?= url('menu') ?>">Thực đơn</a>
        <?php if (!is_admin()): ?><a href="<?= url('booking') ?>">Đặt chỗ</a><?php endif; ?>
        <a href="<?= url('home/story') ?>">Câu chuyện</a>
        <a href="<?= url('home/privacy') ?>">Chính sách</a>
        <?php if (is_admin()): ?>
            <a href="<?= url('admin') ?>">Admin</a>
        <?php endif; ?>
    </nav>
    <div class="actions">
        <?php if (!is_admin()): ?>
            <a class="icon-link cart-link" href="<?= url('cart') ?>" aria-label="Giỏ hàng có <?= Cart::count() ?> sản phẩm">
                <span class="cart-icon" aria-hidden="true"></span>
                <span>Giỏ</span>
                <strong data-cart-badge><?= Cart::count() ?></strong>
            </a>
        <?php endif; ?>
        <?php if (current_user()): ?>
            <a class="icon-link" href="<?= url('account/userAccount') ?>"><?= e(current_user()['full_name'] ?: current_user()['email']) ?></a>
            <form method="post" action="<?= url('account/logout') ?>"><input type="hidden" name="_csrf" value="<?= csrf_token() ?>"><button>Thoát</button></form>
        <?php else: ?>
            <a class="icon-link" href="<?= url('account/login') ?>">Đăng nhập</a>
        <?php endif; ?>
    </div>
</header>
<?php $toastMessages = []; ?>
<?php foreach (['success', 'error'] as $type): if ($msg = flash($type)): ?>
    <?php $toastMessages[] = ['type' => $type, 'message' => $msg]; ?>
<?php endif; endforeach; ?>
<?php if ($toastMessages): ?>
    <div class="toast-stack" role="status" aria-live="polite" aria-atomic="true">
        <?php foreach ($toastMessages as $toast): ?>
            <div class="flash <?= e($toast['type']) ?>" data-toast>
                <span class="flash-icon" aria-hidden="true"><?= $toast['type'] === 'success' ? '✓' : '!' ?></span>
                <span class="flash-message"><?= e($toast['message']) ?></span>
                <button class="flash-close" type="button" aria-label="Đóng thông báo" data-toast-close>×</button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<main><?= $content ?></main>
<footer class="footer">
    <div class="footer-brand">
        <strong>Góc Lặng Cafe</strong>
        <span>Một chốn nhỏ để thưởng thức hương vị thủ công và giữ lại nhịp chậm giữa thành phố.</span>
        <span>Chúng tôi phục vụ cà phê pha máy, cà phê truyền thống, trà thủ công và các món bánh dùng trong ngày. Mỗi món được chuẩn bị vừa đủ, giữ vị mộc mạc, ấm áp và dễ thưởng thức.</span>
    </div>
    <div class="footer-info-grid">
        <div>
            <span class="footer-label">Liên hệ</span>
            <span>124 Đường Hoài Cổ, Quận 3, TP.HCM</span>
            <a href="mailto:hello@goclang.vn">hello@goclang.vn</a>
            <a href="tel:0902124728">0902 124 728</a>
        </div>
        <div>
            <span class="footer-label">Giờ mở cửa</span>
            <span>Thứ 2 - CN: 7:00 - 20:00</span>
            <span>Nhận order cuối: 19:30</span>
        </div>
        <div>
            <span class="footer-label">Dịch vụ</span>
            <span>Dùng tại quán / Mang đi</span>
            <span>Đặt bánh & đồ uống theo ngày</span>
            <span>Không gian phù hợp đọc sách, làm việc nhẹ và gặp gỡ yên tĩnh</span>
        </div>
    </div>
    <div class="footer-expanded">
        <div class="footer-social">
            <span class="footer-label">Theo dõi Góc Lặng</span>
            <div class="footer-links">
                <a href="https://www.instagram.com/goclang.cafe" target="_blank" rel="noopener">Instagram: @goclang.cafe</a>
                <a href="https://www.facebook.com/" target="_blank" rel="noopener">Facebook: Góc Lặng Cafe</a>
                <a href="<?= url('menu') ?>">Thực đơn</a>
                <a href="<?= url('home/story') ?>">Câu chuyện</a>
                <a href="<?= url('home/privacy') ?>">Chính sách</a>
            </div>
        </div>
        <span class="footer-copy">© <?= date('Y') ?> Góc Lặng. All rights reserved.</span>
    </div>
</footer>
<?php $scriptVersion = is_file(__DIR__ . '/../../../public/js/app.js') ? filemtime(__DIR__ . '/../../../public/js/app.js') : time(); ?>
<script src="<?= url('public/js/app.js') ?>?v=<?= $scriptVersion ?>"></script>
</body>
</html>
