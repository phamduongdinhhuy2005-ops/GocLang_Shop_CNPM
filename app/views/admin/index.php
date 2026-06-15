<?php
$statLinks = [
    'Sản phẩm' => url('product'),
    'Đơn hàng' => url('admin/orders'),
    'Lịch đặt chỗ' => url('admin/bookings'),
    'Người dùng' => url('admin/users'),
];
?>
<div class="admin-header">
    <div>
        <h1>Bảng điều khiển</h1>
        <p>Theo dõi sản phẩm, đơn hàng, đặt chỗ và khách hàng trên cùng một không gian làm việc.</p>
    </div>
    <a class="btn primary" href="<?= url('product/add') ?>">Thêm sản phẩm</a>
</div>

<div class="metric-grid">
    <?php foreach ($stats as $label => $value): ?>
        <a class="metric-card metric-card-link" href="<?= e($statLinks[$label] ?? url('admin')) ?>">
            <span><?= e($label) ?></span>
            <strong><?= $value ?></strong>
        </a>
    <?php endforeach; ?>
</div>

<div class="admin-dashboard-grid">
    <div class="chart-card">
        <div class="card-head">
            <h2>Doanh thu 7 ngày</h2>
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
        </div>
        <a href="<?= url('admin/orders') ?>">Cập nhật trạng thái đơn hàng</a>
        <a href="<?= url('admin/bookings') ?>">Xác nhận lịch đặt chỗ</a>
        <a href="<?= url('admin/categories') ?>">Sắp xếp danh mục menu</a>
        <a href="<?= url('product/apiDemo') ?>">Kiểm thử RESTful API</a>
    </div>
</div>
