<?php
class AdminController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $stats = [
            'Sản phẩm' => (int)$this->db->query('SELECT COUNT(*) FROM products')->fetchColumn(),
            'Đơn hàng' => (int)$this->db->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
            'Lịch đặt chỗ' => (int)$this->db->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
            'Người dùng' => (int)$this->db->query('SELECT COUNT(*) FROM users')->fetchColumn(),
        ];
        $weeklyRows = $this->db->query(
            "SELECT DATE(order_date) AS d, SUM(total_amount) AS total
             FROM orders
             WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
             GROUP BY DATE(order_date)
             ORDER BY d ASC"
        )->fetchAll();
        $weeklyByDate = [];
        foreach ($weeklyRows as $row) {
            $weeklyByDate[$row['d']] = (float)$row['total'];
        }

        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = new DateTime("-{$i} days");
            $key = $date->format('Y-m-d');
            $chartData[] = [
                'day' => $date->format('d/m'),
                'total' => $weeklyByDate[$key] ?? 0,
            ];
        }
        $maxVal = max(array_column($chartData, 'total') ?: [0]);
        foreach ($chartData as &$bar) {
            $bar['h'] = $maxVal > 0 ? max(10, round(($bar['total'] / $maxVal) * 100)) : 10;
        }
        unset($bar);

        $this->adminView('admin/index', compact('stats', 'chartData') + ['title' => 'Bảng điều khiển', 'active' => 'dashboard']);
    }

    public function orders(): void
    {
        $this->requireAdmin();
        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'status' => $_GET['status'] ?? '',
            'date_from' => $_GET['date_from'] ?? '',
            'date_to' => $_GET['date_to'] ?? '',
        ];
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 12;
        $model = new OrderModel($this->db);
        $totalOrders = $model->countFiltered($filters);
        $totalPages = max(1, (int)ceil($totalOrders / $perPage));
        $page = min($page, $totalPages);
        $orders = $model->paginatedFiltered($filters, $perPage, ($page - 1) * $perPage);
        $this->adminView('admin/orders', compact('orders', 'filters', 'page', 'perPage', 'totalOrders', 'totalPages') + ['title' => 'Quản lý đơn hàng', 'active' => 'orders']);
    }

    public function orderDetail(int $id): void
    {
        $this->requireAdmin();
        $order = (new OrderModel($this->db))->findAdminWithItems($id);
        if (!$order) {
            http_response_code(404);
            exit('Không tìm thấy đơn hàng.');
        }
        $this->adminView('admin/order_detail', compact('order') + ['title' => 'Chi tiết đơn hàng', 'active' => 'orders']);
    }

    public function updateOrder(int $id): void
    {
        $this->requireAdmin();
        verify_csrf();
        try {
            (new OrderModel($this->db))->updateStatus($id, $_POST['status'] ?? 'Pending');
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
        }
        redirect('admin/orders');
    }

    public function bookings(): void
    {
        $this->requireAdmin();
        $bookings = (new BookingModel($this->db))->all();
        $this->adminView('admin/bookings', compact('bookings') + ['title' => 'Quản lý đặt chỗ', 'active' => 'bookings']);
    }

    public function updateBooking(int $id): void
    {
        $this->requireAdmin();
        verify_csrf();
        (new BookingModel($this->db))->updateStatus($id, $_POST['status'] ?? 'Pending');
        redirect('admin/bookings');
    }

    public function users(): void
    {
        $this->requireAdmin();
        $users = (new UserModel($this->db))->all();
        $this->adminView('admin/users', compact('users') + ['title' => 'Người dùng', 'active' => 'users']);
    }

    public function categories(): void
    {
        $this->requireAdmin();
        $model = new CategoryModel($this->db);
        $toppingModel = new ToppingModel($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $mode = $_POST['mode'] ?? '';
            if ($mode === 'delete') {
                $model->delete((int)$_POST['id']);
            } elseif ($mode === 'add_topping') {
                $name = trim($_POST['name'] ?? '');
                if ($name !== '') {
                    $id = $toppingModel->create((int)$_POST['category_id'], $name, (float)($_POST['price'] ?? 0), (int)($_POST['sort_order'] ?? 0));
                    if ($this->isAjax()) {
                        $this->json(['ok' => true, 'action' => 'add', 'topping' => [
                            'id' => $id,
                            'category_id' => (int)$_POST['category_id'],
                            'name' => $name,
                            'price' => (float)($_POST['price'] ?? 0),
                            'sort_order' => (int)($_POST['sort_order'] ?? 0),
                            'active' => 1,
                        ]]);
                    }
                }
            } elseif ($mode === 'update_topping') {
                $name = trim($_POST['name'] ?? '');
                if ($name !== '') {
                    $active = isset($_POST['active']) ? 1 : 0;
                    $toppingModel->update((int)$_POST['id'], $name, (float)($_POST['price'] ?? 0), (int)($_POST['sort_order'] ?? 0), $active);
                    if ($this->isAjax()) {
                        $this->json(['ok' => true, 'action' => 'update', 'topping' => [
                            'id' => (int)$_POST['id'],
                            'name' => $name,
                            'price' => (float)($_POST['price'] ?? 0),
                            'sort_order' => (int)($_POST['sort_order'] ?? 0),
                            'active' => $active,
                        ]]);
                    }
                }
            } elseif ($mode === 'delete_topping') {
                $id = (int)$_POST['id'];
                $toppingModel->delete($id);
                if ($this->isAjax()) {
                    $this->json(['ok' => true, 'action' => 'delete', 'id' => $id]);
                }
            } elseif (!empty($_POST['id'])) {
                $model->update((int)$_POST['id'], trim($_POST['name']));
            } else {
                $model->create(trim($_POST['name']));
            }
            $redirectPage = max(1, (int)($_GET['page'] ?? $_POST['page'] ?? 1));
            redirect('admin/categories?page=' . $redirectPage);
        }
        $allCategories = $model->all();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 2;
        $totalCategories = count($allCategories);
        $totalPages = max(1, (int)ceil($totalCategories / $perPage));
        $page = min($page, $totalPages);
        $categories = array_slice($allCategories, ($page - 1) * $perPage, $perPage);
        $toppingsByCategory = $toppingModel->groupedByCategory();
        $this->adminView('admin/categories', compact('categories', 'toppingsByCategory', 'page', 'perPage', 'totalCategories', 'totalPages') + ['title' => 'Danh mục & topping', 'active' => 'categories']);
    }

    private function isAjax(): bool
    {
        return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    }
}
