<?php
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function status_class(string $status): string
{
    return strtolower(str_replace('/', '-', $status));
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function url(string $path = ''): string
{
    $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $base = $script === '/' ? '' : rtrim($script, '/');
    return $base . '/' . ltrim($path, '/');
}

function money(float|int|string $amount): string
{
    return number_format((float)$amount, 0, ',', '.') . 'đ';
}

function page_url(int $page): string
{
    $params = $_GET;
    $params['page'] = max(1, $page);
    return '?' . http_build_query($params);
}

function pagination_range(int $page, int $total): array
{
    if ($total <= 7) {
        return range(1, max(1, $total));
    }

    $pages = [1, 2, $page - 1, $page, $page + 1, $total - 1, $total];
    $pages = array_values(array_unique(array_filter($pages, static fn($p) => $p >= 1 && $p <= $total)));
    sort($pages);

    $range = [];
    $prev = 0;
    foreach ($pages as $p) {
        if ($prev && $p > $prev + 1) {
            $range[] = '...';
        }
        $range[] = $p;
        $prev = $p;
    }
    return $range;
}

function image_src(?string $path): string
{
    $path = trim($path ?? '');
    if ($path === '' || preg_match('#^(https?:)?//#', $path) || str_starts_with($path, '/') || str_starts_with($path, 'data:') || str_starts_with($path, 'blob:')) {
        return $path;
    }
    return url($path);
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}

function flash(?string $key = null, ?string $value = null): mixed
{
    if ($key !== null && $value !== null) {
        $_SESSION['flash'][$key] = $value;
        return null;
    }
    if ($key !== null) {
        $v = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $v;
    }
    return $_SESSION['flash'] ?? [];
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['_csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(419);
            exit('CSRF token không hợp lệ.');
        }
    }
}

function status_label(string $status): string
{
    return [
        'Pending' => 'Chờ xác nhận',
        'Confirmed' => 'Đã xác nhận',
        'Processing' => 'Đang xử lý',
        'Ready' => 'Sẵn sàng',
        'Completed' => 'Hoàn tất',
        'Cancelled' => 'Đã hủy',
    ][$status] ?? $status;
}
