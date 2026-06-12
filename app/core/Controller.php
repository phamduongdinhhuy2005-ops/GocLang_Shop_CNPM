<?php
abstract class Controller
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    protected function view(string $view, array $data = [], ?string $layout = 'layouts/main'): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException("View not found: $view");
        }
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        if ($layout) {
            require __DIR__ . '/../views/' . $layout . '.php';
        } else {
            echo $content;
        }
    }

    protected function requireLogin(): void
    {
        if (!current_user()) {
            flash('error', 'Vui lòng đăng nhập để tiếp tục.');
            redirect('account/login');
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireLogin();
        if (!is_admin()) {
            http_response_code(403);
            exit('Bạn không có quyền truy cập.');
        }
    }

    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    protected function input(): array
    {
        $raw = file_get_contents('php://input');
        $json = json_decode($raw ?: '[]', true);
        return is_array($json) ? $json : [];
    }
}
