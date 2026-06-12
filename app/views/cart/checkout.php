<section class="page page-compact">
    <div class="section-head compact-head">
        <p class="eyebrow">Thanh toán</p>
        <h1>Hoàn tất đơn hàng</h1>
        <p>Vui lòng kiểm tra thông tin giao hàng và tổng tiền trước khi xác nhận.</p>
    </div>
    <?php
        $shippingFee = (float)($shippingFee ?? 20000);
        $grandTotal = (float)($grandTotal ?? ((float)$total + $shippingFee));
        $itemCount = array_sum(array_map(static fn($item) => (int)($item['quantity'] ?? 0), $items ?? []));
    ?>
    <div class="checkout-layout compact-layout checkout-upgrade">
        <form method="post" class="form panel dense-form checkout-form-panel">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <section class="checkout-section">
                <div class="checkout-section-head">
                    <span>1</span>
                    <div>
                        <h2>Thông tin giao hàng</h2>
                        <p>Góc Lặng dùng thông tin này để xác nhận và giao đơn.</p>
                    </div>
                </div>
                <?php if (!current_user()): ?>
                    <div class="form-two">
                        <label>Họ tên <input name="guest_name" value="<?= e($_POST['guest_name'] ?? '') ?>" required></label>
                        <label>Số điện thoại <input name="guest_phone" value="<?= e($_POST['guest_phone'] ?? '') ?>" required></label>
                    </div>
                    <label>Email <input type="email" name="guest_email" value="<?= e($_POST['guest_email'] ?? '') ?>" required></label>
                    <p class="muted-note">Bạn có thể đặt hàng mà không cần đăng nhập. Email chỉ dùng để gửi xác nhận đơn.</p>
                <?php else: ?>
                    <p class="account-note">Đơn hàng sẽ được lưu vào tài khoản <strong><?= e(current_user()['email'] ?? '') ?></strong>.</p>
                <?php endif; ?>
                <label>Địa chỉ nhận hàng <input name="shipping_address" value="<?= e($_POST['shipping_address'] ?? '') ?>" placeholder="Số nhà, tên đường, phường/xã..." required></label>
                <label>Ghi chú <textarea name="note" placeholder="Lưu ý giao hàng, thời gian nhận, yêu cầu riêng..."><?= e($_POST['note'] ?? '') ?></textarea></label>
            </section>
            <section class="checkout-section">
                <div class="checkout-section-head">
                    <span>2</span>
                    <div>
                        <h2>Phương thức thanh toán</h2>
                        <p>Chọn cách thanh toán phù hợp với bạn.</p>
                    </div>
                </div>
                <?php $paymentMethod = $_POST['payment_method'] ?? 'COD'; ?>
                <div class="payment-options">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="COD" <?= $paymentMethod === 'COD' ? 'checked' : '' ?>>
                        <span><strong>Thanh toán khi nhận hàng</strong><small>Trả tiền mặt khi nhận đơn.</small></span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="Banking" <?= $paymentMethod === 'Banking' ? 'checked' : '' ?>>
                        <span><strong>Chuyển khoản ngân hàng</strong><small>Thông tin chuyển khoản sẽ có sau khi đặt hàng.</small></span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="Momo" <?= $paymentMethod === 'Momo' ? 'checked' : '' ?>>
                        <span><strong>Ví Momo</strong><small>Nhân viên sẽ xác nhận mã thanh toán.</small></span>
                    </label>
                </div>
            </section>
            <button class="btn primary checkout-submit">Hoàn tất đặt hàng</button>
        </form>
        <aside class="panel summary-panel order-summary-card checkout-summary">
            <p class="eyebrow">Đơn hàng</p>
            <h2>Tổng kết đơn hàng</h2>
            <p class="summary-note"><?= (int)$itemCount ?> món đang chờ xác nhận.</p>
            <div class="checkout-items">
                <?php foreach ($items as $i): ?>
                    <?php $unitPrice = (float)($i['unit_price'] ?? $i['price'] ?? 0); ?>
                    <div class="checkout-line">
                        <span><?= e($i['name'] ?? '') ?> <small>×<?= (int)($i['quantity'] ?? 0) ?></small></span>
                        <strong><?= money($unitPrice * (int)($i['quantity'] ?? 0)) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="summary-lines">
                <div><span>Tạm tính</span><strong><?= money($total) ?></strong></div>
                <div><span>Phí giao hàng</span><strong><?= money($shippingFee) ?></strong></div>
            </div>
            <div class="checkout-total summary-total">
                <span>Tổng thanh toán</span>
                <h2><?= money($grandTotal) ?></h2>
            </div>
            <p class="summary-note">Đã bao gồm phí ship cố định 20.000đ. Thông tin chỉ dùng để phục vụ giao dịch tại Góc Lặng.</p>
        </aside>
    </div>
</section>
