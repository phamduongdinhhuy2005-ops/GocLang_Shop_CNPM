<section class="hero compact-hero">
    <div>
        <p class="eyebrow">Góc lặng giữa lòng thành phố</p>
        <h1>Nơi hương vị thủ công gặp nhịp sống chậm.</h1>
        <p>Cafe, trà và vật phẩm nhỏ được chọn lọc cho những ngày bạn cần một khoảng yên vừa đủ.</p>
        <div class="hero-actions">
            <a class="btn primary" href="<?= url('menu') ?>">Xem thực đơn</a>
            <a class="btn ghost" href="<?= url('booking') ?>">Đặt chỗ</a>
        </div>
    </div>
</section>

<section class="section section-compact">
    <div class="section-head compact-head">
        <p class="eyebrow">Hương vị đặc trưng</p>
        <h2>Những món được chọn nhiều</h2>
        <p>Các lựa chọn dễ bắt đầu nếu bạn ghé Góc Lặng lần đầu.</p>
    </div>
    <div class="grid cards product-grid-compact">
                <?php foreach (array_slice($products, 0, 10) as $p): ?>
            <a class="card product" href="<?= url('product/detail/' . $p['id']) ?>">
                <img src="<?= e(image_src($p['image_url'])) ?>" alt="<?= e($p['name']) ?>">
                <div>
                    <?php if ((int)($p['stock_quantity'] ?? 0) <= 0): ?><span class="badge muted">Hết hàng</span><?php endif; ?>
                    <small><?= e($p['category_name']) ?></small>
                    <h3><?= e($p['name']) ?></h3>
                    <p><?= e($p['description']) ?></p>
                    <strong><?= money($p['price']) ?></strong>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="newsletter compact-newsletter">
    <h2>Giữ một nhịp lặng trong hộp thư.</h2>
    <p>Nhận câu chuyện nhỏ về cafe, món mới theo mùa và ưu đãi từ Góc Lặng.</p>
    <form method="post" action="<?= url('home/subscribe') ?>">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <input type="email" name="email" placeholder="Email của bạn" required>
        <button class="btn primary">Theo dõi</button>
    </form>
</section>
