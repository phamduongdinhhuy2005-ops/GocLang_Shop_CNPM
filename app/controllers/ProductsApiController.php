<?php
class ProductsApiController extends Controller
{
    private ProductModel $products;

    public function __construct()
    {
        parent::__construct();
        $this->products = new ProductModel($this->db);
    }

    public function GET($id = null): void
    {
        if ($id === 'categories') {
            $this->json((new CategoryModel($this->db))->all());
        }
        if ($id) {
            $product = $this->products->find((int)$id);
            $product ? $this->json($product) : $this->json(['message' => 'Không tìm thấy sản phẩm.'], 404);
        }
        $this->json($this->products->all(isset($_GET['category_id']) ? (int)$_GET['category_id'] : null, $_GET['q'] ?? null));
    }

    public function POST(): void
    {
        $this->requireJwtAdmin();
        $data = $this->input();
        $this->validateApi($data);
        $id = $this->products->create($data);
        $this->json(['message' => 'Tạo sản phẩm thành công.', 'id' => $id], 201);
    }

    public function PUT(int $id): void
    {
        $this->requireJwtAdmin();
        $data = $this->input();
        $this->validateApi($data);
        if (!$this->products->find($id)) {
            $this->json(['message' => 'Không tìm thấy sản phẩm.'], 404);
        }
        $this->products->update($id, $data);
        $this->json(['message' => 'Cập nhật thành công.']);
    }

    public function DELETE(int $id): void
    {
        $this->requireJwtAdmin();
        $this->products->delete($id);
        $this->json(['message' => 'Đã xóa sản phẩm.']);
    }

    private function requireJwtAdmin(): void
    {
        $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (!$auth && function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            $auth = $headers['Authorization'] ?? $headers['authorization'] ?? '';
        }
        $token = substr($auth, 0, 7) === 'Bearer ' ? substr($auth, 7) : null;
        $payload = (new JwtService())->verify($token);
        if (!$payload || ($payload['role'] ?? '') !== 'admin') {
            $this->json(['message' => 'JWT không hợp lệ hoặc không có quyền Admin.'], 401);
        }
    }

    private function validateApi(array &$data): void
    {
        $data = [
            'name' => trim($data['name'] ?? ''),
            'description' => trim($data['description'] ?? ''),
            'price' => (float)($data['price'] ?? 0),
            'image_url' => trim($data['image_url'] ?? ''),
            'main_image_2_url' => trim($data['main_image_2_url'] ?? ''),
            'sub_image_url' => trim($data['sub_image_url'] ?? ''),
            'category_id' => (int)($data['category_id'] ?? 1),
            'stock_quantity' => max(0, (int)($data['stock_quantity'] ?? 0)),
            'is_on_sale' => !empty($data['is_on_sale']) ? 1 : 0,
            'discount_percent' => isset($data['discount_percent']) ? (float)$data['discount_percent'] : null,
        ];
        if (strlen($data['name']) < 10 || $data['price'] <= 0 || $data['image_url'] === '' || $data['main_image_2_url'] === '' || $data['sub_image_url'] === '') {
            $this->json(['message' => 'Tên tối thiểu 10 ký tự, giá phải lớn hơn 0 và sản phẩm cần đủ 2 ảnh chính, 1 ảnh phụ.'], 422);
        }
    }
}
