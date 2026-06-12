<section class="page auth-split">
    <div class="auth-art login-art">
        <div>
            <p class="eyebrow">Góc Lặng</p>
            <h1>Đặt lại mật khẩu</h1>
            <p>Chọn mật khẩu mới để tiếp tục theo dõi đơn hàng và lịch đặt chỗ.</p>
        </div>
    </div>
    <div class="auth-panel">
        <form method="post" class="form auth-card">
            <p class="eyebrow">Tài khoản</p>
            <h1>Mật khẩu mới</h1>
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <label>Mật khẩu mới <input type="password" name="password" required minlength="6"></label>
            <label>Xác nhận mật khẩu <input type="password" name="password_confirm" required minlength="6"></label>
            <button class="btn primary">Cập nhật mật khẩu</button>
        </form>
    </div>
</section>
