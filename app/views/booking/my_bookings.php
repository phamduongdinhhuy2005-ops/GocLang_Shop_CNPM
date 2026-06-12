<section class="page page-compact">
    <div class="section-head compact-head">
        <p class="eyebrow">Tài khoản</p>
        <h1>Lịch đặt chỗ</h1>
        <p>Theo dõi các yêu cầu đặt chỗ bạn đã gửi tới Góc Lặng.</p>
    </div>
    <div class="history-panel table-wrap">
        <table>
            <tr><th>Ngày</th><th>Giờ</th><th>Số khách</th><th>Trạng thái</th><th>Ghi chú</th><th>Thao tác</th></tr>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><?= e($b['booking_date']) ?></td>
                    <td><?= e($b['booking_time']) ?></td>
                    <td><?= e((string)$b['guest_count']) ?></td>
                    <td><span class="status-pill <?= e(status_class($b['status'])) ?>"><?= e(status_label($b['status'])) ?></span></td>
                    <td><?= e($b['special_request'] ?? '') ?></td>
                    <td>
                        <?php if ($b['status'] === 'Pending'): ?>
                            <form class="inline" method="post" action="<?= url('booking/delete/' . $b['id']) ?>" data-confirm="Xóa lịch đặt chỗ đang chờ xác nhận này?">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <button class="text-action danger">Xóa</button>
                            </form>
                        <?php else: ?>
                            <span class="muted-note">Đã khóa</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php if (!$bookings): ?>
            <div class="empty-state panel">
                <h2>Chưa có lịch đặt chỗ</h2>
                <p>Khi bạn gửi yêu cầu đặt chỗ, thông tin sẽ xuất hiện tại đây.</p>
                <a class="btn primary" href="<?= url('booking') ?>">Đặt chỗ</a>
            </div>
        <?php endif; ?>
    </div>
</section>
