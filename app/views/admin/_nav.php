<?php $active = $active ?? ''; ?>
<aside class="admin-sidebar" id="admin-sidebar">
    <a class="admin-brand" href="<?= url('admin') ?>">
        <span>Góc Lặng</span>
        <small>Admin Studio</small>
    </a>
    <nav>
        <a class="admin-side-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="<?= url('admin') ?>">Bảng điều khiển</a>
        <a class="admin-side-link <?= $active === 'products' ? 'active' : '' ?>" href="<?= url('product') ?>">Sản phẩm</a>
        <a class="admin-side-link <?= $active === 'orders' ? 'active' : '' ?>" href="<?= url('admin/orders') ?>">Đơn hàng</a>
        <a class="admin-side-link <?= $active === 'bookings' ? 'active' : '' ?>" href="<?= url('admin/bookings') ?>">Đặt chỗ</a>
        <a class="admin-side-link <?= $active === 'users' ? 'active' : '' ?>" href="<?= url('admin/users') ?>">Người dùng</a>
        <a class="admin-side-link <?= $active === 'categories' ? 'active' : '' ?>" href="<?= url('admin/categories') ?>">Danh mục</a>
        <a class="admin-side-link <?= $active === 'api' ? 'active' : '' ?>" href="<?= url('product/apiDemo') ?>">API</a>
    </nav>
</aside>
