<?php
$old ??= [];
$errors ??= [];
$today = date('Y-m-d');
$fullName = $old['full_name'] ?? (current_user()['full_name'] ?? '');
$phone = $old['phone'] ?? (current_user()['phone'] ?? '');
$email = $old['email'] ?? (current_user()['email'] ?? '');
?>
<section class="page page-compact">
    <div class="section-head compact-head">
        <p class="eyebrow">Đặt chỗ</p>
        <h1>Giữ một góc yên cho bạn</h1>
        <p>Chọn thời gian ghé quán, số khách và ghi chú thêm nếu cần.</p>
    </div>
    <div class="booking-layout compact-layout">
        <div class="panel info-panel">
            <h2>Góc Lặng Studio</h2>
            <p>Chúng mình giữ bàn trong 15 phút sau giờ đặt. Với nhóm trên 4 khách, hãy ghi chú thêm để quán chuẩn bị chỗ ngồi phù hợp.</p>
            <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1000&auto=format&fit=crop" alt="Không gian yên tĩnh của Góc Lặng">
        </div>
        <form method="post" class="form panel dense-form">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <?php foreach ($errors as $err): ?><div class="flash error"><?= e($err) ?></div><?php endforeach; ?>
            <div class="form-two">
                <label>Họ tên <input name="full_name" value="<?= e($fullName) ?>" required minlength="2" maxlength="80" autocomplete="name"></label>
                <label>Số điện thoại <input name="phone" value="<?= e($phone) ?>" required minlength="8" maxlength="20" autocomplete="tel" inputmode="tel"></label>
            </div>
            <label>Email <input type="email" name="email" value="<?= e($email) ?>" required maxlength="120" autocomplete="email"></label>
            <div class="form-three">
                <label>Ngày <input type="date" name="booking_date" value="<?= e($old['booking_date'] ?? '') ?>" min="<?= e($today) ?>" required></label>
                <label>Giờ <input type="time" name="booking_time" value="<?= e($old['booking_time'] ?? '') ?>" max="19:30" required></label>
                <label>Số khách <input type="number" name="guest_count" min="1" max="12" value="<?= e((string)($old['guest_count'] ?? 2)) ?>" required></label>
            </div>
            <label>Dịp <input name="occasion" value="<?= e($old['occasion'] ?? '') ?>" maxlength="80" placeholder="Sinh nhật, gặp bạn, làm việc..."></label>
            <label>Yêu cầu thêm <textarea name="special_request" maxlength="300"><?= e($old['special_request'] ?? '') ?></textarea></label>
            <button class="btn primary">Gửi đặt chỗ</button>
        </form>
    </div>
</section>
