<?php $active = 'categories'; ?>
<section class="page admin-shell">
    <?php require __DIR__ . '/_nav.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <div>
                <p class="eyebrow">Cấu trúc menu</p>
                <h1>Danh mục & topping</h1>
                <p>Tạo nhóm sản phẩm và cấu hình topping riêng cho từng danh mục. Hiển thị <?= (int)$perPage ?> danh mục mỗi trang để thao tác topping thoáng hơn.</p>
            </div>
        </div>

        <div class="form-card category-create-card">
            <form method="post" class="form compact-form">
                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                <input name="name" placeholder="Tên danh mục" required>
                <button class="btn primary">Thêm danh mục</button>
            </form>
        </div>

        <div class="category-admin-grid">
            <?php foreach ($categories as $c): ?>
                <?php $categoryToppings = $toppingsByCategory[(int)$c['id']] ?? []; ?>
                <article class="category-card" data-category-card>
                    <div class="category-card-head">
                        <div>
                            <span class="category-id">#<?= (int)$c['id'] ?></span>
                            <h2><?= e($c['name']) ?></h2>
                        </div>
                        <form method="post" class="category-title-form">
                            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                            <input name="name" value="<?= e($c['name']) ?>" aria-label="Tên danh mục">
                            <button class="btn ghost-dark">Lưu tên</button>
                            <button class="text-action danger" name="mode" value="delete" data-confirm="Xóa danh mục này?">Xóa</button>
                        </form>
                    </div>

                    <div class="topping-admin">
                        <div class="topping-admin-head">
                            <div>
                                <h3>Topping của danh mục</h3>
                                <p>Chỉ các sản phẩm thuộc danh mục này mới thấy các lựa chọn bên dưới.</p>
                            </div>
                            <span data-topping-count><?= count($categoryToppings) ?> mục</span>
                        </div>

                        <div class="topping-table" data-topping-table>
                            <div class="topping-table-head">
                                <span>Tên topping</span>
                                <span>Giá</span>
                                <span>Thứ tự</span>
                                <span>Hiển thị</span>
                                <span>Thao tác</span>
                            </div>
                            <div class="topping-list" data-topping-list>
                                <?php foreach ($categoryToppings as $topping): ?>
                                    <form method="post" class="topping-row" data-topping-form="update">
                                        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                        <input type="hidden" name="mode" value="update_topping">
                                        <input type="hidden" name="id" value="<?= (int)$topping['id'] ?>">
                                        <input name="name" value="<?= e($topping['name']) ?>" aria-label="Tên topping">
                                        <input type="number" name="price" value="<?= e((string)(int)round((float)$topping['price'])) ?>" min="0" step="1000" aria-label="Giá topping">
                                        <input type="number" name="sort_order" value="<?= (int)$topping['sort_order'] ?>" min="0" aria-label="Thứ tự">
                                        <label class="switch-line"><input type="checkbox" name="active" <?= !empty($topping['active']) ? 'checked' : '' ?>> Hiện</label>
                                        <div class="row-actions">
                                            <button class="btn ghost-dark">Lưu</button>
                                            <button class="text-action danger" name="mode" value="delete_topping" data-confirm="Xóa topping này?">Xóa</button>
                                        </div>
                                    </form>
                                <?php endforeach; ?>
                            </div>
                            <p class="muted-note <?= $categoryToppings ? 'is-hidden' : '' ?>" data-empty-note>Danh mục này chưa có topping.</p>
                        </div>

                        <form method="post" class="topping-add-form" data-topping-form="add">
                            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                            <input type="hidden" name="mode" value="add_topping">
                            <input type="hidden" name="category_id" value="<?= (int)$c['id'] ?>">
                            <label>Tên topping <input name="name" placeholder="Ví dụ: Kem sữa" required></label>
                            <label>Giá <input type="number" name="price" min="0" step="1000" value="7000"></label>
                            <label>Thứ tự <input type="number" name="sort_order" min="0" value="<?= count($categoryToppings) + 1 ?>"></label>
                            <button class="btn primary">Thêm topping</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="pagination admin-pagination" aria-label="Phân trang danh mục">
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
    </div>
</section>
