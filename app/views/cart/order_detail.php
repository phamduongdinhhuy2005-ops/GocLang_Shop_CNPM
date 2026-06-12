<section class="page page-compact">
    <div class="section-head compact-head">
        <p class="eyebrow">Đơn hàng #<?= (int)$order['id'] ?></p>
        <h1>Chi tiết đơn hàng</h1>
    </div>
    <div class="checkout-layout compact-layout">
        <div class="panel">
            <h2>Sản phẩm đã đặt</h2>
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
            <h2>Thông tin nhận hàng</h2>
            <p><strong>Trạng thái:</strong> <span class="status-pill <?= e(status_class($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></p>
            <p><strong>Địa chỉ:</strong> <?= e($order['shipping_address'] ?? '') ?></p>
            <p><strong>Thanh toán:</strong> <?= e($order['payment_method'] ?? '') ?></p>
            <p><strong>Ghi chú:</strong> <?= e($order['note'] ?? 'Không có') ?></p>
            <div class="checkout-total">
                <span>Tổng thanh toán</span>
                <h2><?= money($order['total_amount']) ?></h2>
            </div>
            <?php if ($order['status'] === 'Pending'): ?>
                <form method="post" action="<?= url('cart/cancelOrder/' . $order['id']) ?>" data-confirm="Bạn có chắc muốn hủy đơn hàng này?">
                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                    <button class="btn ghost-dark">Hủy đơn</button>
                </form>
            <?php endif; ?>
        </aside>
    </div>
</section>
