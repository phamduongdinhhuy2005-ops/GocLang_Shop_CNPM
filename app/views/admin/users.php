<?php $active = 'users'; ?>
<section class="page admin-shell">
    <?php require __DIR__ . '/_nav.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <div>
                <p class="eyebrow">Khách hàng</p>
                <h1>Người dùng</h1>
                <p>Danh sách tài khoản đã đăng ký trong hệ thống Góc Lặng.</p>
            </div>
        </div>
        <div class="data-card table-wrap">
            <table>
                <tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Ngày tạo</th></tr>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>#<?= $u['id'] ?></td>
                        <td><?= e($u['full_name']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><span class="status-pill"><?= e($u['role']) ?></span></td>
                        <td><?= e($u['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</section>
