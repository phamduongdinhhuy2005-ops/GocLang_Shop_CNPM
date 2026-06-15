<div class="admin-header">
    <div>
        <h1>Quản lý đặt chỗ</h1>
        <p>Xác nhận lịch hẹn, số khách và trạng thái giữ bàn cho từng khách hàng.</p>
    </div>
</div>

<div class="data-card table-wrap">
    <?php if (!$bookings): ?>
        <div class="admin-empty">
            <strong>Chưa có lịch đặt chỗ</strong>
            <p>Khách đặt bàn qua trang Đặt chỗ sẽ hiển thị tại đây.</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Khách</th><th>Ngày giờ</th><th>Số khách</th><th>Trạng thái</th><th>Cập nhật</th></tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><?= e($b['full_name']) ?><br><small><?= e($b['phone']) ?></small></td>
                        <td><?= e($b['booking_date']) ?> <?= e($b['booking_time']) ?></td>
                        <td><?= $b['guest_count'] ?></td>
                        <td><span class="status-pill <?= e(status_class($b['status'])) ?>"><?= e(status_label($b['status'])) ?></span></td>
                        <td>
                            <form class="row-form" method="post" action="<?= url('admin/updateBooking/' . $b['id']) ?>">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <select name="status"><?php foreach (['Pending','Confirmed','Cancelled'] as $status): ?><option value="<?= $status ?>" <?= $b['status'] === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option><?php endforeach; ?></select>
                                <button class="btn ghost-dark">Lưu</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
