<?php $priceModel = new ProductModel(Database::pdo()); ?>
<section class="page page-compact">
    <div class="section-head compact-head">
        <p class="eyebrow">Thực đơn</p>
        <h1>Chọn món cho khoảng lặng của bạn</h1>
    </div>
    <form class="filters compact-filters" method="get">
        <?php if (isset($_GET['url'])): ?><input type="hidden" name="url" value="<?= e($_GET['url']) ?>"><?php endif; ?>
        <input name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Tìm sản phẩm...">
        <select name="category">
            <option value="">Tất cả danh mục</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (($_GET['category'] ?? '') == $c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="sort" aria-label="Sắp xếp">
            <option value="" <?= ($sort ?? '') === '' ? 'selected' : '' ?>>Mặc định</option>
            <option value="price_asc" <?= ($sort ?? '') === 'price_asc' ? 'selected' : '' ?>>Giá tăng dần</option>
            <option value="price_desc" <?= ($sort ?? '') === 'price_desc' ? 'selected' : '' ?>>Giá giảm dần</option>
            <option value="newest" <?= ($sort ?? '') === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
            <option value="name_asc" <?= ($sort ?? '') === 'name_asc' ? 'selected' : '' ?>>Tên A-Z</option>
        </select>
        <button class="btn primary">Lọc</button>
    </form>

    <?php if (!$products): ?>
        <div class="panel empty-state">
            <h2>Chưa tìm thấy sản phẩm phù hợp</h2>
            <p>Thử đổi từ khóa hoặc chọn lại danh mục.</p>
            <a class="btn ghost-dark" href="<?= url('menu') ?>">Xem tất cả</a>
        </div>
    <?php else: ?>
        <div class="grid cards product-grid-compact">
            <?php foreach ($products as $p): ?>
                <a class="card product" href="<?= url('product/detail/' . $p['id']) ?>">
                    <img src="<?= e(image_src($p['image_url'])) ?>" alt="<?= e($p['name']) ?>">
                    <div>
                        <?php if ($p['is_on_sale']): ?><span class="badge">-<?= e((string)$p['discount_percent']) ?>%</span><?php endif; ?>
                        <?php if ((int)($p['stock_quantity'] ?? 0) <= 0): ?><span class="badge muted">Hết hàng</span><?php endif; ?>
                        <small><?= e($p['category_name']) ?></small>
                        <h3><?= e($p['name']) ?></h3>
                        <p><?= e($p['description']) ?></p>
                        <strong><?= money($priceModel->salePrice($p)) ?></strong>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Phân trang sản phẩm">
                <a class="<?= $page <= 1 ? 'disabled' : '' ?>" href="<?= $page <= 1 ? '#' : e(page_url($page - 1)) ?>">Trước</a>
                <?php foreach (pagination_range($page, $totalPages) as $i): ?>
                    <?php if ($i === '...'): ?>
                        <span class="pagination-ellipsis">…</span>
                    <?php else: ?>
                        <a class="<?= $i === $page ? 'active' : '' ?>" href="<?= e(page_url($i)) ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
                <a class="<?= $page >= $totalPages ? 'disabled' : '' ?>" href="<?= $page >= $totalPages ? '#' : e(page_url($page + 1)) ?>">Sau</a>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</section>
