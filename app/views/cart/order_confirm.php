<section class="page page-compact narrow">
    <div class="confirm-card panel">
        <div class="confirm-icon">✓</div>
        <p class="eyebrow">Đặt hàng thành công</p>
        <h1>Cảm ơn bạn đã chọn Góc Lặng</h1>
        <?php if ($order): ?>
            <div class="confirm-meta">
                <span>Mã đơn <strong>#<?= $order['id'] ?></strong></span>
                <span class="status-pill <?= e(status_class($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span>
            </div>
            <p class="confirm-amount"><?= money($order['total_amount']) ?></p>
            <p class="confirm-note">
                Chúng mình sẽ xác nhận đơn trong thời gian sớm nhất.<br>
                <?php if (current_user()): ?>
                    Bạn có thể theo dõi đơn trong mục <em>Tài khoản → Lịch sử đơn hàng</em>.
                <?php else: ?>
                    Thông tin xác nhận đã được gửi tới email bạn cung cấp.
                <?php endif; ?>
            </p>
        <?php endif; ?>
        <div class="hero-actions confirm-actions">
            <?php if (current_user()): ?>
                <a class="btn primary" href="<?= url('cart/orderHistory') ?>">Xem đơn hàng</a>
            <?php else: ?>
                <a class="btn primary" href="<?= url('account/register') ?>">Tạo tài khoản</a>
            <?php endif; ?>
            <a class="btn ghost-dark" href="<?= url('menu') ?>">Tiếp tục chọn món</a>
        </div>
    </div>
</section>
