<?php $active = 'api'; ?>
<section class="page admin-shell api-page">
    <?php require __DIR__ . '/../admin/_nav.php'; ?>
    <div class="admin-content">
        <div class="admin-header">
            <div>
                <p class="eyebrow">Bài 5 RESTful API</p>
                <h1>Quản lý dữ liệu qua API</h1>
                <p>Phản hồi API được ưu tiên hiển thị ở đầu trang; các form bên dưới dùng để kiểm thử thêm, sửa, xóa dữ liệu.</p>
            </div>
            <a class="btn ghost-dark" href="<?= url('product') ?>">Về sản phẩm</a>
        </div>

        <section class="endpoint-card api-response-card">
            <div class="api-response-head">
                <div>
                    <span class="method get">OUTPUT</span>
                    <h2>Phản hồi API</h2>
                    <p>Kết quả request hiển thị trong khung lớn, có cuộn riêng để không làm kéo dài giao diện.</p>
                </div>
                <button class="btn ghost-dark" type="button" onclick="clearOutput()">Xóa</button>
            </div>
            <div class="api-quick-actions">
                <button class="btn ghost-dark" type="button" onclick="loadProducts(true)">Lấy toàn bộ sản phẩm</button>
                <button class="btn ghost-dark" type="button" onclick="loadCategories(true)">Lấy toàn bộ danh mục</button>
                <button class="btn primary" type="button" onclick="loadAllData()">Lấy toàn bộ dữ liệu</button>
            </div>
            <pre id="apiOut" class="code-panel">Sẵn sàng kiểm thử API.</pre>
        </section>

        <div class="api-control-stack">
            <section class="endpoint-card api-auth-card">
                <div class="api-card-head">
                    <div>
                        <span class="method post">POST</span>
                        <h2>Đăng nhập API</h2>
                        <p><code>/product/api/auth</code> dùng để lấy token cho các request cần quyền admin.</p>
                    </div>
                </div>
                <div class="api-field-grid">
                    <input id="apiEmail" value="admin@goclang.vn" autocomplete="username" aria-label="Email API">
                    <input id="apiPass" value="Admin@123" type="password" autocomplete="current-password" aria-label="Mật khẩu API">
                </div>
                <button class="btn primary" type="button" onclick="loginApi()">Đăng nhập API</button>
                <textarea id="token" class="api-token-box" placeholder="JWT token"></textarea>
            </section>

            <section class="endpoint-card api-resource-card">
                <div class="api-card-head">
                    <div>
                        <span class="method get">CATEGORY</span>
                        <h2>Danh mục</h2>
                        <p><code>/product/api/categories</code> hoặc alias ngắn: <code>/api/categories</code>.</p>
                    </div>
                    <button class="btn ghost-dark" type="button" onclick="loadCategories(true)">Tải lại</button>
                </div>

                <form id="categoryForm" class="api-form-grid compact">
                    <input id="categoryId" placeholder="ID khi sửa/xóa" aria-label="ID danh mục">
                    <input id="categoryName" placeholder="Tên danh mục" required aria-label="Tên danh mục">
                    <div class="api-button-row">
                        <button class="btn primary" type="submit">Thêm/Sửa</button>
                        <button class="btn danger" type="button" onclick="deleteCategory()">Xóa</button>
                    </div>
                </form>

                <div class="api-table-panel">
                    <table class="api-mini-table" id="categoryTable">
                        <tr><th>ID</th><th>Tên danh mục</th><th></th></tr>
                    </table>
                </div>
            </section>

            <section class="endpoint-card api-resource-card api-product-card">
                <div class="api-card-head">
                    <div>
                        <span class="method post">PRODUCT</span>
                        <h2>Sản phẩm</h2>
                        <p><code>/product/api/products</code> hoặc alias ngắn: <code>/api/products</code>.</p>
                    </div>
                    <button class="btn ghost-dark" type="button" onclick="loadProducts(true)">Tải lại</button>
                </div>

                <form id="productForm" class="api-form-grid product">
                    <input id="productId" placeholder="ID khi sửa/xóa" aria-label="ID sản phẩm">
                    <input id="productName" placeholder="Tên sản phẩm tối thiểu 10 ký tự" required aria-label="Tên sản phẩm">
                    <textarea id="productDescription" placeholder="Mô tả" aria-label="Mô tả sản phẩm"></textarea>
                    <div class="api-two-cols">
                        <input id="productPrice" type="number" min="1000" step="1000" placeholder="Giá" required aria-label="Giá sản phẩm">
                        <input id="productStock" type="number" min="0" step="1" placeholder="Tồn kho" value="20" aria-label="Tồn kho">
                    </div>
                    <select id="productCategory" aria-label="Danh mục sản phẩm"></select>
                    <input id="productImage" placeholder="Ảnh chính 1 URL" aria-label="Ảnh chính 1">
                    <input id="productMainImage2" placeholder="Ảnh chính 2 URL" aria-label="Ảnh chính 2">
                    <input id="productSubImage" placeholder="Ảnh phụ URL" aria-label="Ảnh phụ">
                    <div class="api-two-cols">
                        <label class="check api-check"><input id="productSale" type="checkbox"> Đang khuyến mãi</label>
                        <input id="productDiscount" type="number" min="0" max="100" step="1" placeholder="% giảm" aria-label="Phần trăm giảm">
                    </div>
                    <div class="api-button-row">
                        <button class="btn primary" type="submit">Thêm/Sửa</button>
                        <button class="btn danger" type="button" onclick="deleteProductApi()">Xóa</button>
                    </div>
                </form>

                <div class="api-table-panel products">
                    <table class="api-mini-table" id="productTable">
                        <tr><th>ID</th><th>Tên</th><th>Danh mục</th><th>Giá</th><th></th></tr>
                    </table>
                </div>
                <div class="api-pagination">
                    <button class="btn ghost-dark" type="button" onclick="changeProductPage(-1)">Trước</button>
                    <span id="productPageInfo">Trang 1/1</span>
                    <button class="btn ghost-dark" type="button" onclick="changeProductPage(1)">Sau</button>
                </div>
            </section>
        </div>
    </div>
</section>

<script>
const API = {
    auth: '<?= url('product/api/auth') ?>',
    products: '<?= url('product/api/products') ?>',
    categories: '<?= url('product/api/categories') ?>'
};

const sampleImages = [
    'https://images.unsplash.com/photo-1544787219-7f47ccb76574?q=80&w=900&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1597318181409-cf64d0b5d8a2?q=80&w=900&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=900&auto=format&fit=crop'
];

const productPager = {
    items: [],
    page: 1,
    perPage: 5
};

function authHeaders() {
    const bearer = token.value.trim();
    return bearer ? { Authorization: `Bearer ${bearer}` } : {};
}

async function requestApi(url, options = {}) {
    const { silent = false, ...fetchOptions } = options;
    const res = await fetch(url, {
        ...fetchOptions,
        headers: {
            Accept: 'application/json',
            ...(fetchOptions.body ? { 'Content-Type': 'application/json' } : {}),
            ...authHeaders(),
            ...(fetchOptions.headers || {})
        }
    });
    const text = await res.text();
    let data;
    try {
        data = text ? JSON.parse(text) : null;
    } catch (error) {
        data = text;
    }
    if (!silent) {
        showOutput({ status: res.status, data });
    }
    if (!res.ok) {
        throw new Error((data && data.message) || 'Request thất bại');
    }
    return data;
}

function showOutput(payload) {
    apiOut.textContent = JSON.stringify(payload, null, 2);
}

async function loginApi() {
    const data = await requestApi(API.auth, {
        method: 'POST',
        body: JSON.stringify({ email: apiEmail.value, password: apiPass.value })
    });
    token.value = data.token || '';
}

async function loadAllData() {
    const [categories, products] = await Promise.all([
        requestApi(API.categories, { silent: true }),
        requestApi(API.products, { silent: true })
    ]);
    renderCategories(categories);
    productPager.items = products;
    productPager.page = 1;
    renderProductsPage();
    showOutput({
        status: 200,
        data: {
            categories,
            products
        }
    });
}

async function loadCategories(focusOutput = false) {
    const categories = await requestApi(API.categories, { silent: !focusOutput });
    renderCategories(categories);
    if (focusOutput) {
        showOutput({ status: 200, data: categories });
    }
    return categories;
}

function renderCategories(categories) {
    categoryTable.innerHTML = '<tr><th>ID</th><th>Tên danh mục</th><th></th></tr>' + categories.map(category => `
        <tr>
            <td>#${category.id}</td>
            <td>${escapeHtml(category.name)}</td>
            <td><button class="text-action" type="button" onclick='fillCategory(${JSON.stringify(category)})'>Chọn</button></td>
        </tr>
    `).join('');
    productCategory.innerHTML = categories.map(category => `<option value="${category.id}">${escapeHtml(category.name)}</option>`).join('');
}

async function saveCategory(event) {
    event.preventDefault();
    const id = categoryId.value.trim();
    await requestApi(id ? `${API.categories}/${id}` : API.categories, {
        method: id ? 'PUT' : 'POST',
        body: JSON.stringify({ name: categoryName.value })
    });
    categoryForm.reset();
    await loadCategories();
}

async function deleteCategory() {
    const id = categoryId.value.trim();
    if (!id || !confirm('Xóa danh mục này?')) return;
    await requestApi(`${API.categories}/${id}`, { method: 'DELETE' });
    categoryForm.reset();
    await loadCategories();
}

function fillCategory(category) {
    categoryId.value = category.id;
    categoryName.value = category.name;
}

async function loadProducts(focusOutput = false) {
    const products = await requestApi(API.products, { silent: !focusOutput });
    productPager.items = products;
    productPager.page = 1;
    renderProductsPage();
    if (focusOutput) {
        showOutput({ status: 200, data: products });
    }
    return products;
}

function renderProductsPage() {
    const totalPages = Math.max(1, Math.ceil(productPager.items.length / productPager.perPage));
    productPager.page = Math.min(Math.max(1, productPager.page), totalPages);
    const start = (productPager.page - 1) * productPager.perPage;
    const rows = productPager.items.slice(start, start + productPager.perPage);

    productTable.innerHTML = '<tr><th>ID</th><th>Tên</th><th>Danh mục</th><th>Giá</th><th></th></tr>' + rows.map(product => `
        <tr>
            <td>#${product.id}</td>
            <td>${escapeHtml(product.name)}</td>
            <td>${escapeHtml(product.category_name || '')}</td>
            <td>${Number(product.price || 0).toLocaleString('vi-VN')}đ</td>
            <td><button class="text-action" type="button" onclick='fillProduct(${JSON.stringify(product)})'>Chọn</button></td>
        </tr>
    `).join('');

    productPageInfo.textContent = `Trang ${productPager.page}/${totalPages} · ${productPager.items.length} sản phẩm`;
}

function changeProductPage(step) {
    productPager.page += step;
    renderProductsPage();
}

async function saveProduct(event) {
    event.preventDefault();
    const id = productId.value.trim();
    await requestApi(id ? `${API.products}/${id}` : API.products, {
        method: id ? 'PUT' : 'POST',
        body: JSON.stringify(productPayload())
    });
    productForm.reset();
    setDefaultImages();
    await loadProducts();
}

async function deleteProductApi() {
    const id = productId.value.trim();
    if (!id || !confirm('Xóa sản phẩm này?')) return;
    await requestApi(`${API.products}/${id}`, { method: 'DELETE' });
    productForm.reset();
    setDefaultImages();
    await loadProducts();
}

function productPayload() {
    return {
        name: productName.value,
        description: productDescription.value,
        price: Number(productPrice.value),
        category_id: Number(productCategory.value || 1),
        stock_quantity: Number(productStock.value || 0),
        image_url: productImage.value,
        main_image_2_url: productMainImage2.value,
        sub_image_url: productSubImage.value,
        is_on_sale: productSale.checked ? 1 : 0,
        discount_percent: productDiscount.value === '' ? null : Number(productDiscount.value)
    };
}

function fillProduct(product) {
    productId.value = product.id;
    productName.value = product.name || '';
    productDescription.value = product.description || '';
    productPrice.value = Math.round(Number(product.price || 0));
    productCategory.value = product.category_id || '';
    productStock.value = product.stock_quantity || 0;
    productImage.value = product.image_url || sampleImages[0];
    productMainImage2.value = product.main_image_2_url || sampleImages[1];
    productSubImage.value = product.sub_image_url || sampleImages[2];
    productSale.checked = Number(product.is_on_sale || 0) === 1;
    productDiscount.value = product.discount_percent || '';
}

function setDefaultImages() {
    productImage.value = sampleImages[0];
    productMainImage2.value = sampleImages[1];
    productSubImage.value = sampleImages[2];
    productName.value ||= 'Sản phẩm API mới';
    productPrice.value ||= 55000;
    productStock.value ||= 20;
}

function clearOutput() {
    apiOut.textContent = 'Sẵn sàng kiểm thử API.';
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    }[char]));
}

categoryForm.addEventListener('submit', saveCategory);
productForm.addEventListener('submit', saveProduct);
setDefaultImages();
loadCategories().then(() => loadProducts()).catch(error => apiOut.textContent = error.message);
</script>
