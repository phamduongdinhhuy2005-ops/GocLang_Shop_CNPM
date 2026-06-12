<?php
class MenuController extends Controller
{
    public function index(): void
    {
        $category = isset($_GET['category']) ? (int)$_GET['category'] : null;
        $q = trim($_GET['q'] ?? '') ?: null;
        $sort = $_GET['sort'] ?? '';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;

        $productModel = new ProductModel($this->db);
        $totalProducts = $productModel->countAll($category, $q);
        $totalPages = max(1, (int)ceil($totalProducts / $perPage));
        $page = min($page, $totalPages);
        $products = $productModel->paginated($category, $q, $perPage, ($page - 1) * $perPage, $sort);
        $categories = (new CategoryModel($this->db))->all();

        $this->view('menu/index', compact('products', 'categories', 'page', 'perPage', 'totalProducts', 'totalPages', 'sort') + ['title' => 'Thực đơn']);
    }
}
