<?php
$active = 'products';
$priceModel = new ProductModel(Database::pdo());
?>
<section class="page admin-shell admin-compact">
    <?php require __DIR__ . '/../admin/_nav.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <div>
                <p class="eyebrow">Kho sản phẩm</p>
                <h1>Quản lý sản phẩm</h1>
                <p><?= (int)$totalProducts ?> sản phẩm, hiển thị <?= (int)$perPage ?> dòng mỗi trang để thao tác nhanh hơn.</p>
            </div>
            <div class="toolbar-actions">
                <a class="btn ghost-dark" href="<?= url('product/apiDemo') ?>">Demo API</a>
                <a class="btn primary" href="<?= url('product/add') ?>">Thêm sản phẩm</a>
            </div>
        </div>

        <form class="toolbar compact-filters" method="get">
            <?php if (isset($_GET['url'])): ?><input type="hidden" name="url" value="<?= e($_GET['url']) ?>"><?php endif; ?>
            <input type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Tìm theo tên sản phẩm">
            <select name="category" aria-label="Lọc danh mục">
                <option value="">Tất cả danh mục</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (($_GET['category'] ?? '') == $c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn ghost-dark">Lọc</button>
        </form>

        <div class="data-card table-wrap admin-product-card">
            <table class="admin-product-table">
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Tên</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Tồn kho</th>
                    <th>Khuyến mãi</th>
                    <th>Thao tác</th>
                </tr>
                <?php foreach ($products as $p): ?>
                    <?php
                    $isSale = !empty($p['is_on_sale']) && (float)($p['discount_percent'] ?? 0) > 0;
                    $salePrice = $priceModel->salePrice($p);
                    $stock = (int)($p['stock_quantity'] ?? 0);
                    ?>
                    <tr>
                        <td>#<?= $p['id'] ?></td>
                        <td><img class="table-thumb" src="<?= e(image_src($p['image_url'])) ?>" alt="<?= e($p['name']) ?>"></td>
                        <td>
                            <div class="admin-product-name">
                                <strong><?= e($p['name']) ?></strong>
                                <?php if ($isSale): ?><span class="sale-chip">Đang giảm -<?= (int)$p['discount_percent'] ?>%</span><?php endif; ?>
                            </div>
                        </td>
                        <td><?= e($p['category_name']) ?></td>
                        <td>
                            <div class="admin-price">
                                <?php if ($isSale): ?><del><?= money($p['price']) ?></del><?php endif; ?>
                                <strong><?= money($isSale ? $salePrice : $p['price']) ?></strong>
                            </div>
                        </td>
                        <td>
                            <div class="stock-cell">
                                <strong><?= $stock ?></strong>
                            </div>
                        </td>
                        <td>
                            <?php if ($isSale): ?>
                                <span class="status-pill sale">Đang bật</span>
                            <?php else: ?>
                                <span class="status-pill">Không</span>
                            <?php endif; ?>
                        </td>
                        <td class="admin-actions-cell">
                            <a class="text-action" href="<?= url('product/edit/' . $p['id']) ?>">Sửa</a>
                            <form class="inline" method="post" action="<?= url('product/delete/' . $p['id']) ?>" onsubmit="return confirm('Xóa sản phẩm này?')">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <button class="text-action danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="pagination admin-pagination" aria-label="Phân trang quản lý sản phẩm">
                <a class="<?= $page <= 1 ? 'disabled' : '' ?>" href="<?= $page <= 1 ? '#' : e(page_url($page - 1)) ?>">Trước</a>
                <?php foreach (pagination_range($page, $totalPages) as $i): ?>
                    <?php if ($i === '...'): ?>
                        <span class="pagination-ellipsis">...</span>
                    <?php else: ?>
                        <a class="<?= $i === $page ? 'active' : '' ?>" href="<?= e(page_url($i)) ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
                <a class="<?= $page >= $totalPages ? 'disabled' : '' ?>" href="<?= $page >= $totalPages ? '#' : e(page_url($page + 1)) ?>">Sau</a>
            </nav>
        <?php endif; ?>
    </div>
</section>
