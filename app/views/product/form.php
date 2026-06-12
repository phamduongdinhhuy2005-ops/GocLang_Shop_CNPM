<?php $active = 'products'; ?>
<section class="page admin-shell">
    <?php require __DIR__ . '/../admin/_nav.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <div>
                <p class="eyebrow">Biên tập menu</p>
                <h1><?= e($title) ?></h1>
                <p>Mỗi sản phẩm cần 2 ảnh chính và 1 ảnh phụ để gallery hiển thị đầy đủ ở trang chi tiết.</p>
            </div>
            <a class="btn ghost-dark" href="<?= url('product') ?>">Quay lại danh sách</a>
        </div>

        <?php foreach ($errors as $err): ?><div class="flash error"><?= e($err) ?></div><?php endforeach; ?>

        <form method="post" action="<?= url($action) ?>" class="form admin-form-grid" enctype="multipart/form-data">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">

            <div class="form-card">
                <div class="card-head">
                    <h2>Thông tin chung</h2>
                    <span>Menu</span>
                </div>
                <label>Tên sản phẩm
                    <input name="name" value="<?= e($product['name'] ?? '') ?>" required minlength="10" maxlength="100">
                </label>
                <label>Mô tả
                    <textarea name="description"><?= e($product['description'] ?? '') ?></textarea>
                </label>
                <label>Danh mục
                    <select name="category_id">
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= (($product['category_id'] ?? '') == $c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Số lượng tồn kho
                    <input type="number" name="stock_quantity" value="<?= e((string)(int)($product['stock_quantity'] ?? 20)) ?>" min="0" step="1" required>
                </label>
            </div>

            <div class="form-card">
                <div class="card-head">
                    <h2>Giá & khuyến mãi</h2>
                    <span>Bán hàng</span>
                </div>
                <label>Giá
                    <input type="number" name="price" value="<?= e(isset($product['price']) ? (string)(int)round((float)$product['price']) : '') ?>" min="1000" step="1000" required>
                </label>
                <label class="check"><input type="checkbox" name="is_on_sale" <?= !empty($product['is_on_sale']) ? 'checked' : '' ?>> Đang khuyến mãi</label>
                <label>Phần trăm giảm
                    <input type="number" name="discount_percent" min="0" max="100" step="1" value="<?= e(isset($product['discount_percent']) ? (string)(int)round((float)$product['discount_percent']) : '') ?>">
                </label>
            </div>

            <div class="form-card form-card-wide">
                <div class="card-head">
                    <h2>Thư viện ảnh</h2>
                    <span>2 chính + 1 phụ</span>
                </div>
                <div class="image-field-grid">
                    <div class="image-field featured">
                        <label>Ảnh chính 1
                            <input name="image_url" value="<?= e($product['image_url'] ?? '') ?>" placeholder="Dán URL ảnh hoặc chọn tệp bên dưới" data-preview-input="preview-main-1">
                        </label>
                        <input type="file" name="image_file" accept="image/*" data-preview-file="preview-main-1">
                        <div class="image-preview"><img id="preview-main-1" src="<?= e(image_src($product['image_url'] ?? '')) ?>" alt="Xem trước ảnh chính 1"></div>
                    </div>
                    <div class="image-field">
                        <label>Ảnh chính 2
                            <input name="main_image_2_url" value="<?= e($product['main_image_2_url'] ?? '') ?>" placeholder="Dán URL ảnh hoặc chọn tệp bên dưới" data-preview-input="preview-main-2">
                        </label>
                        <input type="file" name="main_image_2_file" accept="image/*" data-preview-file="preview-main-2">
                        <div class="image-preview"><img id="preview-main-2" src="<?= e(image_src($product['main_image_2_url'] ?? '')) ?>" alt="Xem trước ảnh chính 2"></div>
                    </div>
                    <div class="image-field">
                        <label>Ảnh phụ
                            <input name="sub_image_url" value="<?= e($product['sub_image_url'] ?? '') ?>" placeholder="Dán URL ảnh hoặc chọn tệp bên dưới" data-preview-input="preview-sub">
                        </label>
                        <input type="file" name="sub_image_file" accept="image/*" data-preview-file="preview-sub">
                        <div class="image-preview"><img id="preview-sub" src="<?= e(image_src($product['sub_image_url'] ?? '')) ?>" alt="Xem trước ảnh phụ"></div>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn primary">Lưu sản phẩm</button>
                <a class="btn ghost-dark" href="<?= url('product') ?>">Hủy</a>
            </div>
        </form>
    </div>
</section>
