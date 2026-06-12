<section class="page auth-split">
    <div class="auth-art login-art">
        <div>
            <p class="eyebrow">Góc Lặng</p>
            <h1>Chào mừng trở lại</h1>
            <p>Đăng nhập để xem lịch sử đơn hàng, đặt chỗ và lưu lại những món bạn yêu thích.</p>
        </div>
    </div>
    <div class="auth-panel">
        <form method="post" class="form auth-card">
            <p class="eyebrow">Tài khoản</p>
            <h1>Đăng nhập</h1>
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <label>Email <input type="email" name="email" required></label>
            <label>Mật khẩu <input type="password" name="password" required></label>
            <button class="btn primary">Đăng nhập</button>
            <p class="auth-links">Quên mật khẩu? <a href="<?= url('account/forgot') ?>">Đặt lại tại đây</a></p>
            <p class="auth-links">Chưa có tài khoản? <a href="<?= url('account/register') ?>">Đăng ký</a></p>
        </form>
    </div>
</section>
