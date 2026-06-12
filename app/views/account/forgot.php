<section class="page auth-split">
    <div class="auth-art login-art">
        <div>
            <p class="eyebrow">Góc Lặng</p>
            <h1>Lấy lại nhịp quen</h1>
            <p>Nhập email tài khoản để nhận liên kết đặt lại mật khẩu.</p>
        </div>
    </div>
    <div class="auth-panel">
        <form method="post" class="form auth-card">
            <p class="eyebrow">Tài khoản</p>
            <h1>Quên mật khẩu</h1>
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <label>Email <input type="email" name="email" required></label>
            <button class="btn primary">Gửi liên kết</button>
            <p class="auth-links"><a href="<?= url('account/login') ?>">Quay lại đăng nhập</a></p>
        </form>
    </div>
</section>
