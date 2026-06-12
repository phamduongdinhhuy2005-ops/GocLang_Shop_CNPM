<section class="page page-compact narrow">
    <div class="section-head compact-head">
        <p class="eyebrow">Tài khoản</p>
        <h1>Chỉnh sửa hồ sơ</h1>
    </div>
    <div class="grid two">
        <form method="post" class="form panel">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="mode" value="profile">
            <h2>Thông tin cá nhân</h2>
            <label>Họ tên <input name="full_name" value="<?= e($user['full_name'] ?? '') ?>" required></label>
            <label>Số điện thoại <input name="phone" value="<?= e($user['phone'] ?? '') ?>"></label>
            <button class="btn primary">Lưu hồ sơ</button>
        </form>
        <form method="post" class="form panel">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="mode" value="password">
            <h2>Đổi mật khẩu</h2>
            <label>Mật khẩu cũ <input type="password" name="current_password" required></label>
            <label>Mật khẩu mới <input type="password" name="password" required minlength="6"></label>
            <label>Xác nhận mật khẩu mới <input type="password" name="password_confirm" required minlength="6"></label>
            <button class="btn ghost-dark">Đổi mật khẩu</button>
        </form>
    </div>
</section>
