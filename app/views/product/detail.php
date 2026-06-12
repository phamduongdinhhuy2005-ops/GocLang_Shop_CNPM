<section class="page product-detail page-compact">
    <div class="product-gallery">
        <?php $galleryImages = array_values(array_filter([$product['image_url'] ?? '', $product['main_image_2_url'] ?? '', $product['sub_image_url'] ?? ''])); ?>
        <?php if ($galleryImages): ?>
            <button class="gallery-main" type="button" data-lightbox-open aria-label="Mở ảnh <?= e($product['name']) ?>">
                <img src="<?= e(image_src($galleryImages[0])) ?>" alt="<?= e($product['name']) ?>" data-gallery-main>
            </button>
            <?php $subImages = array_slice($galleryImages, 1, 2); ?>
            <?php if ($subImages): ?>
                <div class="gallery-thumbs" aria-label="Ảnh phụ sản phẩm">
                    <?php foreach ($subImages as $index => $image): ?>
                        <button type="button" data-gallery-thumb="<?= e(image_src($image)) ?>" aria-label="Xem ảnh phụ <?= $index + 1 ?>">
                            <img src="<?= e(image_src($image)) ?>" alt="<?= e($product['name']) ?>">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <div class="product-info">
        <p class="eyebrow"><?= e($product['category_name']) ?></p>
        <h1><?= e($product['name']) ?></h1>
        <?php $displayPrice = (new ProductModel(Database::pdo()))->salePrice($product); ?>
        <?php $stockQuantity = (int)($product['stock_quantity'] ?? 0); ?>
        <?php
            $categoryName = $product['category_name'] ?? '';
            $categoryKey = function_exists('mb_strtolower') ? mb_strtolower($categoryName, 'UTF-8') : strtolower($categoryName);
            $isFoodCategory = str_contains($categoryKey, 'bánh') || str_contains($categoryKey, 'món');
            $optionLabel = $isFoodCategory ? 'Khẩu vị' : 'Lượng đường';
            $optionChoices = $isFoodCategory
                ? ['Nguyên bản', 'Ít sốt', 'Thêm sốt']
                : ['0%', '50%', '100%'];
        ?>
        <h2 data-product-price><?= money($displayPrice) ?></h2>
        <p class="stock-note <?= $stockQuantity <= 0 ? 'out' : '' ?>">
            <?= $stockQuantity > 0 ? 'Còn ' . $stockQuantity . ' phần trong hôm nay' : 'Món này hiện đã hết hàng' ?>
        </p>
        <p><?= e($product['description']) ?></p>
        <form method="post" action="<?= is_admin() ? url('product/edit/' . $product['id']) : url('cart/add') ?>" class="panel dense-form purchase-form" data-purchase-form data-base-price="<?= e((string)$displayPrice) ?>">
                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <input type="hidden" name="option_label" value="<?= e($optionLabel) ?>">
                <div class="form-three">
                    <label>Số lượng <input type="number" name="quantity" value="<?= $stockQuantity > 0 ? 1 : 0 ?>" min="<?= $stockQuantity > 0 ? 1 : 0 ?>" max="<?= max(0, $stockQuantity) ?>" <?= $stockQuantity <= 0 ? 'disabled' : '' ?>></label>
                    <label>Size
                        <select name="size">
                            <option value="S" data-price-adjust="-5000">S -5.000đ</option>
                            <option value="M" data-price-adjust="0" selected>M</option>
                            <option value="L" data-price-adjust="5000">L +5.000đ</option>
                        </select>
                    </label>
                    <label><?= e($optionLabel) ?>
                        <select name="sugar">
                            <?php foreach ($optionChoices as $choice): ?>
                                <option <?= $choice === ($isFoodCategory ? 'Nguyên bản' : '100%') ? 'selected' : '' ?>><?= e($choice) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>
                <?php if (!empty($toppings)): ?>
                    <fieldset class="topping-fieldset" data-topping-pager data-page-size="4">
                        <legend>Topping</legend>
                        <div class="topping-options">
                            <?php foreach ($toppings as $topping): ?>
                                <label class="topping-option" data-topping-item>
                                    <input type="checkbox" name="toppings[]" value="<?= (int)$topping['id'] ?>" data-price="<?= e((string)$topping['price']) ?>">
                                    <span>
                                        <strong><?= e($topping['name']) ?></strong>
                                        <small>+<?= money($topping['price']) ?></small>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($toppings) > 4): ?>
                            <div class="topping-pager-controls">
                                <button type="button" class="btn ghost-dark" data-topping-prev>Trước</button>
                                <span data-topping-page-label>1/1</span>
                                <button type="button" class="btn ghost-dark" data-topping-next>Sau</button>
                            </div>
                        <?php endif; ?>
                    </fieldset>
                <?php endif; ?>
                <div class="purchase-total">
                    <span>Tạm tính theo lựa chọn</span>
                    <strong data-purchase-total><?= money($displayPrice) ?></strong>
                    <small data-purchase-breakdown>Đơn giá <?= money($displayPrice) ?> × 1 | Size M, chưa chọn topping</small>
                </div>
                <div class="purchase-actions">
                    <span class="purchase-note">
                        <?= is_admin() ? 'Admin đang xem trước các tùy chọn khách hàng sẽ thấy.' : 'Có thể chỉnh số lượng trong giỏ hàng trước khi thanh toán.' ?>
                    </span>
                    <?php if (is_admin()): ?>
                        <a class="btn primary cart-submit" href="<?= url('product/edit/' . $product['id']) ?>">Chỉnh sửa sản phẩm</a>
                    <?php else: ?>
                        <button class="btn primary cart-submit" <?= $stockQuantity <= 0 ? 'disabled' : '' ?>><?= $stockQuantity > 0 ? 'Thêm vào giỏ' : 'Hết hàng' ?></button>
                    <?php endif; ?>
                </div>
        </form>
    </div>
</section>

<?php if (!empty($relatedProducts)): ?>
    <section class="section page-compact related-products">
        <div class="section-head compact-head">
            <p class="eyebrow">Gợi ý thêm</p>
            <h2>Sản phẩm nổi bật khác</h2>
        </div>
        <div class="grid cards product-grid-compact">
            <?php foreach ($relatedProducts as $p): ?>
                <a class="card product" href="<?= url('product/detail/' . $p['id']) ?>">
                    <img src="<?= e(image_src($p['image_url'])) ?>" alt="<?= e($p['name']) ?>">
                    <div>
                        <small><?= e($p['category_name']) ?></small>
                        <h3><?= e($p['name']) ?></h3>
                        <strong><?= money((new ProductModel(Database::pdo()))->salePrice($p)) ?></strong>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<div class="lightbox" hidden data-lightbox>
    <button type="button" class="lightbox-close" data-lightbox-close aria-label="Đóng ảnh">×</button>
    <img src="" alt="<?= e($product['name']) ?>" data-lightbox-image>
</div>
