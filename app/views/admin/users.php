<div class="admin-header">
    <div>
        <h1>Người dùng</h1>
        <p>Danh sách tài khoản đã đăng ký trong hệ thống Góc Lặng.</p>
    </div>
</div>

<div class="data-card table-wrap">
    <?php if (!$users): ?>
        <div class="admin-empty">
            <strong>Chưa có người dùng</strong>
            <p>Tài khoản khách hàng sẽ xuất hiện sau khi đăng ký.</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Ngày tạo</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>#<?= $u['id'] ?></td>
                        <td><?= e($u['full_name']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><span class="status-pill"><?= e($u['role']) ?></span></td>
                        <td><?= e($u['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
