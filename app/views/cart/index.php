<section class="page page-compact">
    <div class="section-head compact-head">
        <p class="eyebrow">Giỏ hàng</p>
        <h1>Hoàn tất lựa chọn của bạn</h1>
        <p>Kiểm tra món, tùy chọn và số lượng trước khi thanh toán.</p>
    </div>
    <?php
        $shippingFee = (float)($shippingFee ?? 20000);
        $grandTotal = (float)($grandTotal ?? ((float)$total + $shippingFee));
        $itemCount = array_sum(array_map(static fn($item) => (int)($item['quantity'] ?? 0), $items ?? []));
    ?>
    <?php if (!$items): ?>
        <div class="panel empty-state">
            <h2>Giỏ hàng đang trống</h2>
            <p>Chọn vài món từ thực đơn để bắt đầu đơn hàng.</p>
            <a class="btn primary" href="<?= url('menu') ?>">Chọn món</a>
        </div>
    <?php else: ?>
        <form method="post" action="<?= url('cart/update') ?>" data-cart-form data-shipping-fee="<?= (int)$shippingFee ?>">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <div class="cart-layout compact-layout cart-upgrade">
                <div class="panel cart-list-panel">
                    <div class="cart-panel-head">
                        <div>
                            <h2>Sản phẩm đã chọn</h2>
                            <p><span data-cart-count-label><?= (int)$itemCount ?></span> món trong giỏ, số tiền sẽ tự cập nhật khi đổi số lượng.</p>
                        </div>
                        <a class="btn ghost-dark" href="<?= url('menu') ?>">Thêm món</a>
                    </div>
                    <div class="cart-table-head" aria-hidden="true">
                        <span>Sản phẩm</span>
                        <span>Đơn giá</span>
                        <span>Số lượng</span>
                        <span>Tạm tính</span>
                        <span></span>
                    </div>
                    <?php foreach ($items as $key => $i): ?>
                        <?php
                            $unitPrice = (float)($i['unit_price'] ?? $i['price'] ?? 0);
                            $quantity = (int)($i['quantity'] ?? 0);
                            $maxQuantity = isset($i['stock_quantity']) ? (int)$i['stock_quantity'] : 99;
                        ?>
                        <div class="cart-item" data-cart-item data-unit-price="<?= e((string)$unitPrice) ?>">
                            <div class="cart-product-cell">
                                <img src="<?= e(image_src($i['image_url'] ?? '')) ?>" alt="<?= e($i['name'] ?? 'Sản phẩm') ?>">
                                <div>
                                    <h3><?= e($i['name'] ?? 'Sản phẩm') ?></h3>
                                    <?php $optionLabel = $i['option_label'] ?? 'Lượng đường'; ?>
                                    <p>Size <?= e($i['size'] ?? 'M') ?>, <?= e($optionLabel) ?> <?= e($i['sugar'] ?? '100%') ?><?= !empty($i['toppings']) ? ', ' . e($i['toppings']) : '' ?></p>
                                    <?php if (isset($i['stock_quantity'])): ?><p>Còn <?= (int)$i['stock_quantity'] ?> phần trong kho</p><?php endif; ?>
                                </div>
                            </div>
                            <strong class="cart-price"><?= money($unitPrice) ?></strong>
                            <label class="quantity-field">
                                <span>Số lượng</span>
                                <input type="number" name="quantity[<?= e($key) ?>]" value="<?= $quantity ?>" min="0" max="<?= $maxQuantity ?>" aria-label="Số lượng <?= e($i['name'] ?? 'Sản phẩm') ?>">
                            </label>
                            <strong class="cart-line-total" data-cart-line-total><?= money($unitPrice * $quantity) ?></strong>
                            <button class="remove-btn" name="key" value="<?= e($key) ?>" formaction="<?= url('cart/remove') ?>" formmethod="post" aria-label="Xóa <?= e($i['name'] ?? '') ?>">×</button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <aside class="panel summary-panel order-summary-card">
                    <p class="eyebrow">Tóm tắt</p>
                    <h2>Tổng kết đơn hàng</h2>
                    <div class="summary-lines">
                        <div><span>Tạm tính</span><strong data-cart-subtotal><?= money($total) ?></strong></div>
                        <div><span>Phí giao hàng</span><strong data-cart-shipping><?= money($shippingFee) ?></strong></div>
                    </div>
                    <div class="summary-total">
                        <span>Tổng thanh toán</span>
                        <strong data-cart-grand-total><?= money($grandTotal) ?></strong>
                    </div>
                    <p class="summary-note">Phí ship cố định 20.000đ cho mỗi đơn giao trong khu vực phục vụ.</p>
                    <div class="summary-actions">
                        <a class="btn primary" href="<?= url('cart/checkout') ?>">Thanh toán</a>
                    </div>
                </aside>
            </div>
        </form>
    <?php endif; ?>
</section>
