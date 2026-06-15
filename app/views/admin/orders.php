<div class="admin-header">
    <div>
        <h1>Quản lý đơn hàng</h1>
        <p><?= (int)$totalOrders ?> đơn hàng, hiển thị <?= (int)$perPage ?> dòng mỗi trang.</p>
    </div>
</div>

<form class="toolbar order-toolbar" method="get">
    <?php if (isset($_GET['url'])): ?><input type="hidden" name="url" value="<?= e($_GET['url']) ?>"><?php endif; ?>
    <input type="search" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="Tìm mã đơn, tên hoặc email">
    <select name="status" aria-label="Lọc trạng thái">
        <option value="">Tất cả trạng thái</option>
        <?php foreach (['Pending','Confirmed','Processing','Ready','Completed','Cancelled'] as $status): ?>
            <option value="<?= $status ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="date" name="date_from" value="<?= e($filters['date_from'] ?? '') ?>" aria-label="Từ ngày">
    <input type="date" name="date_to" value="<?= e($filters['date_to'] ?? '') ?>" aria-label="Đến ngày">
    <button class="btn ghost-dark">Lọc</button>
</form>

<div class="data-card table-wrap">
    <?php if (!$orders): ?>
        <div class="admin-empty">
            <strong>Chưa có đơn hàng</strong>
            <p>Đơn hàng mới từ cửa hàng sẽ xuất hiện tại đây.</p>
            <a class="btn ghost-dark" href="<?= url('menu') ?>">Xem cửa hàng</a>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Mã</th><th>Khách</th><th>Ngày</th><th>Tổng</th><th>Trạng thái</th><th>Cập nhật</th><th>Chi tiết</th></tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td><?= e($o['full_name']) ?><br><small><?= e($o['email']) ?></small></td>
                        <td><?= e($o['order_date']) ?></td>
                        <td><?= money($o['total_amount']) ?></td>
                        <td><span class="status-pill <?= e(status_class($o['status'])) ?>"><?= e(status_label($o['status'])) ?></span></td>
                        <td>
                            <form class="row-form" method="post" action="<?= url('admin/updateOrder/' . $o['id']) ?>">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <select name="status"><?php foreach (['Pending','Confirmed','Processing','Ready','Completed','Cancelled'] as $status): ?><option value="<?= $status ?>" <?= $o['status'] === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option><?php endforeach; ?></select>
                                <button class="btn ghost-dark">Lưu</button>
                            </form>
                        </td>
                        <td><a class="text-action" href="<?= url('admin/orderDetail/' . $o['id']) ?>">Xem</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php if ($totalPages > 1): ?>
    <nav class="pagination admin-pagination" aria-label="Phân trang đơn hàng">
        <a class="<?= $page <= 1 ? 'disabled' : '' ?>" href="<?= $page <= 1 ? '#' : e(page_url($page - 1)) ?>">Trước</a>
        <?php foreach (pagination_range($page, $totalPages) as $i): ?>
            <?php if ($i === '...'): ?>
                <span class="pagination-ellipsis">…</span>
            <?php else: ?>
                <a class="<?= $i === $page ? 'active' : '' ?>" href="<?= e(page_url($i)) ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
        <a class="<?= $page >= $totalPages ? 'disabled' : '' ?>" href="<?= $page >= $totalPages ? '#' : e(page_url($page + 1)) ?>">Sau</a>
    </nav>
<?php endif; ?>
