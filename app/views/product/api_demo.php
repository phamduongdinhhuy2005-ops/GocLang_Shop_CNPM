<?php $active = 'api'; ?>
<section class="page admin-shell">
    <?php require __DIR__ . '/../admin/_nav.php'; ?>
    <div class="admin-content">
        <div class="api-docs">
            <div class="admin-header">
                <div>
                    <p class="eyebrow">Developer console</p>
                    <h1>Demo RESTful API + JWT</h1>
                    <p>Kiểm thử nhanh endpoint đăng nhập và danh sách sản phẩm trước khi tích hợp với giao diện hoặc ứng dụng bên ngoài.</p>
                </div>
                <a class="btn ghost-dark" href="<?= url('product') ?>">Về sản phẩm</a>
            </div>

            <div class="api-grid">
                <div class="endpoint-card">
                    <span class="method post">POST</span>
                    <h2>/api/auth</h2>
                    <p>Lấy JWT bằng tài khoản admin.</p>
                    <input id="apiEmail" value="admin@goclang.vn">
                    <input id="apiPass" value="Admin@123" type="password">
                    <button class="btn primary" onclick="loginApi()">Đăng nhập API</button>
                    <textarea id="token" placeholder="JWT token"></textarea>
                </div>
                <div class="endpoint-card">
                    <span class="method get">GET</span>
                    <h2>/api/products</h2>
                    <p>Tải danh sách sản phẩm công khai.</p>
                    <button class="btn dark" onclick="getProducts()">Tải sản phẩm</button>
                    <pre id="apiOut" class="code-panel"></pre>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
async function loginApi(){
 const res=await fetch('<?= url('api/auth') ?>',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({email:apiEmail.value,password:apiPass.value})});
 const data=await res.json(); token.value=data.token||''; apiOut.textContent=JSON.stringify(data,null,2);
}
async function getProducts(){
 const res=await fetch('<?= url('api/products') ?>');
 apiOut.textContent=JSON.stringify(await res.json(),null,2);
}
</script>
