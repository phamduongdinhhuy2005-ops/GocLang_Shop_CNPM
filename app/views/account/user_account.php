<section class="page account-layout">
    <aside class="profile-card">
        <p class="eyebrow">Hồ sơ</p>
        <h1>Tài khoản của tôi</h1>
        <div class="avatar-mark"><?= e(strtoupper(substr(current_user()['full_name'], 0, 1))) ?></div>
        <h2><?= e(current_user()['full_name']) ?></h2>
        <p><?= e(current_user()['email']) ?></p>
        <div class="profile-stats">
            <span><strong><?= count($orders) ?></strong> đơn hàng</span>
            <span><strong><?= count($bookings) ?></strong> lịch đặt chỗ</span>
        </div>
        <div class="profile-actions">
            <a class="btn ghost-dark" href="<?= url('account/editProfile') ?>">Chỉnh sửa hồ sơ</a>
            <a class="btn ghost-dark" href="<?= url('booking/myBookings') ?>">Xem lịch đặt chỗ</a>
        </div>
    </aside>
    <div class="account-content">
        <div class="card-head">
            <h2>Đơn hàng gần đây</h2>
            <span>Lịch sử</span>
        </div>
        <?php require __DIR__ . '/../cart/history.php'; ?>

        <div class="card-head account-section-head">
            <h2>Lịch đặt chỗ</h2>
            <a class="text-action" href="<?= url('booking/myBookings') ?>">Xem tất cả</a>
        </div>
        <div class="reservation-grid">
            <?php foreach ($bookings as $booking): ?>
                <div class="reservation-card">
                    <strong><?= e($booking['booking_date']) ?> · <?= e($booking['booking_time']) ?></strong>
                    <span><?= (int)$booking['guest_count'] ?> khách</span>
                    <em><?= e(status_label($booking['status'])) ?></em>
                </div>
            <?php endforeach; ?>
            <?php if (!$bookings): ?>
                <div class="panel">Bạn chưa có lịch đặt chỗ nào.</div>
            <?php endif; ?>
        </div>
    </div>
</section>
