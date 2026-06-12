<div class="history-panel table-wrap">
    <table>
        <tr><th>Mã</th><th>Ngày</th><th>Tổng</th><th>Thanh toán</th><th>Trạng thái</th><th>Chi tiết</th></tr>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?= $o['id'] ?></td>
                <td><?= e($o['order_date']) ?></td>
                <td><?= money($o['total_amount']) ?></td>
                <td><?= e($o['payment_method']) ?></td>
                <td><span class="status-pill <?= e(status_class($o['status'])) ?>"><?= e(status_label($o['status'])) ?></span></td>
                <td>
                    <a class="text-action" href="<?= url('cart/orderDetail/' . $o['id']) ?>">Xem</a>
                    <?php if ($o['status'] === 'Pending'): ?>
                        <form class="inline" method="post" action="<?= url('cart/cancelOrder/' . $o['id']) ?>" data-confirm="Bạn có chắc muốn hủy đơn hàng này?">
                            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                            <button class="text-action danger">Hủy</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
