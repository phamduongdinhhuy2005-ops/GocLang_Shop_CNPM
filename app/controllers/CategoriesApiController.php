<?php
class CategoriesApiController extends Controller
{
    private CategoryModel $categories;

    public function __construct()
    {
        parent::__construct();
        $this->categories = new CategoryModel($this->db);
    }

    public function GET($id = null): void
    {
        if ($id) {
            $category = $this->categories->find((int)$id);
            $category ? $this->json($category) : $this->json(['message' => 'Không tìm thấy danh mục.'], 404);
        }
        $this->json($this->categories->all());
    }

    public function POST(): void
    {
        $this->requireJwtAdmin();
        $name = $this->categoryName();
        $id = $this->categories->create($name);
        $this->json(['message' => 'Tạo danh mục thành công.', 'id' => $id], 201);
    }

    public function PUT(int $id): void
    {
        $this->requireJwtAdmin();
        if (!$this->categories->find($id)) {
            $this->json(['message' => 'Không tìm thấy danh mục.'], 404);
        }
        $this->categories->update($id, $this->categoryName());
        $this->json(['message' => 'Cập nhật danh mục thành công.']);
    }

    public function DELETE(int $id): void
    {
        $this->requireJwtAdmin();
        if (!$this->categories->find($id)) {
            $this->json(['message' => 'Không tìm thấy danh mục.'], 404);
        }
        try {
            $this->categories->delete($id);
        } catch (PDOException) {
            $this->json(['message' => 'Không thể xóa danh mục đang có sản phẩm hoặc topping.'], 409);
        }
        $this->json(['message' => 'Đã xóa danh mục.']);
    }

    private function categoryName(): string
    {
        $data = $this->input();
        $name = trim($data['name'] ?? '');
        if (strlen($name) < 2 || strlen($name) > 100) {
            $this->json(['message' => 'Tên danh mục phải từ 2 đến 100 ký tự.'], 422);
        }
        return $name;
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
}
