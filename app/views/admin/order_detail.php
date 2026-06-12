<?php $active = 'orders'; ?>
<section class="page admin-shell">
    <?php require __DIR__ . '/_nav.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <div>
                <p class="eyebrow">Đơn hàng #<?= (int)$order['id'] ?></p>
                <h1>Chi tiết đơn hàng</h1>
                <p><?= e($order['full_name']) ?> · <?= e($order['email']) ?></p>
            </div>
            <a class="btn ghost-dark" href="<?= url('admin/orders') ?>">Quay lại</a>
        </div>

        <div class="checkout-layout compact-layout">
            <div class="panel">
                <h2>Sản phẩm</h2>
                <?php foreach ($order['items'] as $item): ?>
                    <div class="order-line">
                        <img src="<?= e(image_src($item['image_url'] ?? '')) ?>" alt="<?= e($item['name'] ?? 'Sản phẩm') ?>">
                        <div>
                            <strong><?= e($item['name'] ?? '') ?></strong>
                            <span><?= e($item['item_note'] ?? '') ?></span>
                        </div>
                        <span>×<?= (int)$item['quantity'] ?></span>
                        <strong><?= money((float)$item['unit_price'] * (int)$item['quantity']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
            <aside class="panel summary-panel">
                <h2>Thông tin đơn</h2>
                <p><strong>Trạng thái:</strong> <span class="status-pill <?= e(status_class($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></p>
                <p><strong>Ngày đặt:</strong> <?= e($order['order_date']) ?></p>
                <p><strong>SĐT:</strong> <?= e($order['phone'] ?? '') ?></p>
                <p><strong>Địa chỉ:</strong> <?= e($order['shipping_address'] ?? '') ?></p>
                <p><strong>Thanh toán:</strong> <?= e($order['payment_method'] ?? '') ?></p>
                <p><strong>Ghi chú:</strong> <?= e($order['note'] ?? 'Không có') ?></p>
                <div class="checkout-total">
                    <span>Tổng thanh toán</span>
                    <h2><?= money($order['total_amount']) ?></h2>
                </div>
            </aside>
        </div>
    </div>
</section>
