<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/app/core/helpers.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Controller.php';
require_once __DIR__ . '/app/core/JwtService.php';
require_once __DIR__ . '/app/core/Mailer.php';

if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

spl_autoload_register(function (string $class): void {
    foreach (['controllers', 'models'] as $dir) {
        $file = __DIR__ . "/app/$dir/$class.php";
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

$url = $_GET['url'] ?? '';
$url = trim(filter_var($url, FILTER_SANITIZE_URL), '/');
$parts = $url === '' ? [] : explode('/', $url);
$isApiRequest = ($parts[0] ?? '') === 'api' || (($parts[0] ?? '') === 'product' && ($parts[1] ?? '') === 'api');

try {
    if (($parts[0] ?? '') === 'api') {
        $controllerName = ucfirst($parts[1] ?? 'products') . 'ApiController';
        $action = $_SERVER['REQUEST_METHOD'];
        $params = array_slice($parts, 2);
    } elseif (($parts[0] ?? '') === 'product' && ($parts[1] ?? '') === 'api') {
        $resource = $parts[2] ?? 'products';
        $resourceMap = [
            'product' => 'Product',
            'products' => 'Products',
            'category' => 'Category',
            'categories' => 'Categories',
            'auth' => 'Auth',
        ];
        $controllerName = ($resourceMap[$resource] ?? ucfirst($resource)) . 'ApiController';
        $action = $_SERVER['REQUEST_METHOD'];
        $params = array_slice($parts, 3);
    } else {
        $controllerName = isset($parts[0]) && $parts[0] !== ''
            ? ucfirst($parts[0]) . 'Controller'
            : 'HomeController';
        $action = $parts[1] ?? 'index';
        $params = array_slice($parts, 2);
    }

    $params = array_map(
        static fn($value) => is_numeric($value) && (string)(int)$value === (string)$value ? (int)$value : $value,
        $params
    );

    if (!class_exists($controllerName)) {
        http_response_code(404);
        if ($isApiRequest) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['message' => 'API controller not found.'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        exit("Không tìm thấy controller: " . e($controllerName));
    }

    $controller = new $controllerName();
    if (!method_exists($controller, $action)) {
        http_response_code($isApiRequest ? 405 : 404);
        if ($isApiRequest) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['message' => 'Method Not Allowed'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        exit("Không tìm thấy action: " . e($action));
    }

    call_user_func_array([$controller, $action], $params);
} catch (Throwable $e) {
    http_response_code(500);
    if ($isApiRequest) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Lỗi máy chủ', 'detail' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        exit;
    }
    echo '<h1>Lỗi hệ thống</h1><p>' . e($e->getMessage()) . '</p>';
}
