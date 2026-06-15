<?php
class ProductController extends Controller
{
    private ProductModel $products;
    private CategoryModel $categories;

    public function __construct()
    {
        parent::__construct();
        $this->products = new ProductModel($this->db);
        $this->categories = new CategoryModel($this->db);
    }

    public function index(): void
    {
        $this->requireAdmin();
        $category = isset($_GET['category']) ? (int)$_GET['category'] : null;
        $q = trim($_GET['q'] ?? '') ?: null;
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 8;
        $totalProducts = $this->products->countAll($category, $q);
        $totalPages = max(1, (int)ceil($totalProducts / $perPage));
        $page = min($page, $totalPages);
        $products = $this->products->paginated($category, $q, $perPage, ($page - 1) * $perPage);
        $categories = $this->categories->all();
        $this->adminView('product/index', compact('products', 'categories', 'page', 'perPage', 'totalProducts', 'totalPages') + ['title' => 'Quản lý sản phẩm', 'active' => 'products', 'adminShellClass' => 'admin-compact']);
    }

    public function detail(int $id): void
    {
        $product = $this->products->find($id);
        if (!$product) {
            http_response_code(404);
            exit('Không tìm thấy sản phẩm.');
        }
        $toppings = (new ToppingModel($this->db))->forCategory((int)$product['category_id']);
        $relatedProducts = $this->products->related((int)$product['category_id'], (int)$product['id']);
        $og_image = image_src($product['image_url'] ?? '');
        $this->view('product/detail', compact('product', 'toppings', 'relatedProducts', 'og_image') + ['title' => $product['name']]);
    }

    public function add(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $data = $this->validated();
            if (!empty($data['errors'])) {
                $categories = $this->categories->all();
                $this->adminView('product/form', ['product' => $_POST, 'categories' => $categories, 'errors' => $data['errors'], 'action' => 'product/add', 'title' => 'Thêm sản phẩm', 'active' => 'products']);
                return;
            }
            $this->products->create($data);
            flash('success', 'Đã thêm sản phẩm thành công.');
            redirect('product');
        }
        $categories = $this->categories->all();
        $this->adminView('product/form', ['product' => [], 'categories' => $categories, 'errors' => [], 'action' => 'product/add', 'title' => 'Thêm sản phẩm', 'active' => 'products']);
    }

    public function edit(int $id): void
    {
        $this->requireAdmin();
        $product = $this->products->find($id);
        if (!$product) {
            exit('Không tìm thấy sản phẩm.');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $data = $this->validated();
            if (!empty($data['errors'])) {
                $categories = $this->categories->all();
                $this->adminView('product/form', ['product' => array_merge($product, $_POST), 'categories' => $categories, 'errors' => $data['errors'], 'action' => "product/edit/$id", 'title' => 'Sửa sản phẩm', 'active' => 'products']);
                return;
            }
            $this->products->update($id, $data);
            flash('success', 'Đã cập nhật sản phẩm.');
            redirect('product');
        }
        $categories = $this->categories->all();
        $this->adminView('product/form', ['product' => $product, 'categories' => $categories, 'errors' => [], 'action' => "product/edit/$id", 'title' => 'Sửa sản phẩm', 'active' => 'products']);
    }

    public function delete(int $id): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('product');
        }
        verify_csrf();
        $this->products->delete($id);
        flash('success', 'Đã xóa sản phẩm.');
        redirect('product');
    }

    public function apiDemo(): void
    {
        $this->requireAdmin();
        $this->adminView('product/api_demo', ['title' => 'Demo RESTful API', 'active' => 'api', 'adminShellClass' => 'api-page']);
    }

    private function validated(): array
    {
        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $stockQuantity = max(0, (int)($_POST['stock_quantity'] ?? 0));
        $errors = [];
        if (strlen($name) < 10 || strlen($name) > 100) {
            $errors[] = 'Tên sản phẩm bắt buộc, từ 10 đến 100 ký tự.';
        }
        if ($price <= 0) {
            $errors[] = 'Giá phải lớn hơn 0.';
        }
        $imageUrl = $this->imageValue('image_url', 'image_file');
        $mainImage2Url = $this->imageValue('main_image_2_url', 'main_image_2_file');
        $subImageUrl = $this->imageValue('sub_image_url', 'sub_image_file');

        if ($imageUrl === '') {
            $errors[] = 'Ảnh chính 1 là bắt buộc.';
        }
        if ($mainImage2Url === '') {
            $errors[] = 'Ảnh chính 2 là bắt buộc.';
        }
        if ($subImageUrl === '') {
            $errors[] = 'Ảnh phụ là bắt buộc.';
        }
        if ($errors) {
            return ['errors' => $errors];
        }
        return [
            'name' => $name,
            'description' => trim($_POST['description'] ?? ''),
            'price' => $price,
            'image_url' => $imageUrl,
            'main_image_2_url' => $mainImage2Url,
            'sub_image_url' => $subImageUrl,
            'category_id' => (int)($_POST['category_id'] ?? 1),
            'stock_quantity' => $stockQuantity,
            'is_on_sale' => isset($_POST['is_on_sale']) ? 1 : 0,
            'discount_percent' => $_POST['discount_percent'] !== '' ? (float)$_POST['discount_percent'] : null,
        ];
    }

    private function imageValue(string $urlField, string $fileField): string
    {
        $uploaded = $this->uploadImage($fileField);
        if ($uploaded !== '') {
            return $uploaded;
        }
        return trim($_POST[$urlField] ?? '');
    }

    private function uploadImage(string $field): string
    {
        if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return '';
        }
        if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return '';
        }

        $tmp = $_FILES[$field]['tmp_name'];
        $mime = mime_content_type($tmp);
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        if (!isset($extensions[$mime])) {
            return '';
        }

        $dir = __DIR__ . '/../../public/uploads/products';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $filename = uniqid('product_', true) . '.' . $extensions[$mime];
        $target = $dir . '/' . $filename;
        if (!move_uploaded_file($tmp, $target)) {
            return '';
        }

        return 'public/uploads/products/' . $filename;
    }
}
