<?php $active = 'dashboard'; ?>
<section class="page admin-shell">
    <?php require __DIR__ . '/_nav.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <div>
                <p class="eyebrow">Tổng quan hôm nay</p>
                <h1>Bảng điều khiển Admin</h1>
                <p>Theo dõi sản phẩm, đơn hàng, đặt chỗ và khách hàng của Góc Lặng trên cùng một không gian làm việc.</p>
            </div>
            <a class="btn primary" href="<?= url('product/add') ?>">Thêm sản phẩm</a>
        </div>

        <div class="metric-grid">
            <?php foreach ($stats as $label => $value): ?>
                <div class="metric-card">
                    <span><?= e($label) ?></span>
                    <strong><?= $value ?></strong>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="admin-dashboard-grid">
            <div class="chart-card">
                <div class="card-head">
                    <h2>Nhịp vận hành</h2>
                    <span>Tuần này</span>
                </div>
                <div class="bar-chart" aria-label="Doanh thu 7 ngày qua">
                    <?php foreach ($chartData as $bar): ?>
                        <span style="--h:<?= (int)$bar['h'] ?>%" title="<?= e($bar['day']) ?>: <?= money($bar['total']) ?>"></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="recent-list">
                <div class="card-head">
                    <h2>Truy cập nhanh</h2>
                    <span>Quản trị</span>
                </div>
                <a href="<?= url('admin/orders') ?>">Cập nhật trạng thái đơn hàng</a>
                <a href="<?= url('admin/bookings') ?>">Xác nhận lịch đặt chỗ</a>
                <a href="<?= url('admin/categories') ?>">Sắp xếp danh mục menu</a>
                <a href="<?= url('product/apiDemo') ?>">Kiểm thử RESTful API</a>
            </div>
        </div>
    </div>
</section>
