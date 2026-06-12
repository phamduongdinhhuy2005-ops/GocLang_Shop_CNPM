<section class="page auth-split">
    <div class="auth-art register-art">
        <div>
            <p class="eyebrow">Thành viên mới</p>
            <h1>Tạo tài khoản Góc Lặng</h1>
            <p>Lưu thông tin liên hệ để đặt bàn nhanh hơn và theo dõi các đơn hàng đã đặt.</p>
        </div>
    </div>
    <div class="auth-panel">
        <form method="post" class="form auth-card">
            <p class="eyebrow">Bắt đầu</p>
            <h1>Đăng ký</h1>
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <label>Họ tên <input name="full_name" required></label>
            <label>Email <input type="email" name="email" required></label>
            <label>Số điện thoại <input name="phone"></label>
            <label>Mật khẩu <input type="password" name="password" minlength="6" required></label>
            <button class="btn primary">Tạo tài khoản</button>
            <p class="auth-links">Đã có tài khoản? <a href="<?= url('account/login') ?>">Đăng nhập</a></p>
        </form>
    </div>
</section>
