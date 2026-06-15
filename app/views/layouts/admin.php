<?php
$title = $title ?? 'Quản trị';
$active = $active ?? '';
$adminShellClass = trim($adminShellClass ?? '');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($title) ?> · Góc Lặng Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Be+Vietnam+Pro:wght@400;500;700&display=swap" rel="stylesheet">
    <?php $styleVersion = is_file(__DIR__ . '/../../../public/css/style.css') ? filemtime(__DIR__ . '/../../../public/css/style.css') : time(); ?>
    <link rel="stylesheet" href="<?= url('public/css/style.css') ?>?v=<?= $styleVersion ?>">
</head>
<body class="admin-app">
<header class="admin-topbar">
    <button class="admin-nav-toggle" type="button" aria-label="Mở menu quản trị" aria-expanded="false" aria-controls="admin-sidebar">
        <span></span><span></span><span></span>
    </button>
    <a class="admin-topbar-brand" href="<?= url('admin') ?>">
        <span>Góc Lặng</span>
        <small>Quản trị</small>
    </a>
    <div class="admin-topbar-actions">
        <a class="admin-topbar-link" href="<?= url('menu') ?>">Xem cửa hàng</a>
        <?php if (current_user()): ?>
            <span class="admin-topbar-user"><?= e(current_user()['full_name'] ?: current_user()['email']) ?></span>
            <form method="post" action="<?= url('account/logout') ?>">
                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                <button class="btn ghost-dark admin-logout-btn" type="submit">Thoát</button>
            </form>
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
<div class="admin-workspace">
    <section class="page admin-shell <?= e($adminShellClass) ?>">
        <?php require __DIR__ . '/../admin/_nav.php'; ?>
        <div class="admin-content">
            <?= $content ?>
        </div>
    </section>
</div>
<?php $scriptVersion = is_file(__DIR__ . '/../../../public/js/app.js') ? filemtime(__DIR__ . '/../../../public/js/app.js') : time(); ?>
<script src="<?= url('public/js/app.js') ?>?v=<?= $scriptVersion ?>"></script>
</body>
</html>
