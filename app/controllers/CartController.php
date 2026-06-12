<?php
class CartController extends Controller
{
    private const SHIPPING_FEE = 20000;

    public function index(): void
    {
        if (is_admin()) {
            flash('error', 'Admin không sử dụng chức năng giỏ hàng.');
            redirect('admin');
        }
        $subtotal = Cart::total();
        $this->view('cart/index', [
            'items' => Cart::items(),
            'total' => $subtotal,
            'shippingFee' => self::SHIPPING_FEE,
            'grandTotal' => $subtotal + self::SHIPPING_FEE,
            'title' => 'Giỏ hàng',
        ]);
    }

    public function add(): void
    {
        verify_csrf();
        if (is_admin()) {
            flash('error', 'Admin không thể đặt đồ. Vui lòng dùng tài khoản khách hàng.');
            redirect('product');
        }
        $product = (new ProductModel($this->db))->find((int)($_POST['product_id'] ?? 0));
        if (!$product) {
            flash('error', 'Sản phẩm không tồn tại.');
            redirect('menu');
        }

        $pm = new ProductModel($this->db);
        $requestedQuantity = max(1, (int)($_POST['quantity'] ?? 1));
        $stock = $pm->stockFor((int)$product['id']);
        $inCart = Cart::quantityForProduct((int)$product['id']);
        if ($stock <= 0 || $inCart + $requestedQuantity > $stock) {
            flash('error', 'Số lượng trong kho không đủ. Hiện còn ' . max(0, $stock - $inCart) . ' phần có thể thêm.');
            redirect('product/detail/' . $product['id']);
        }

        $price = $pm->salePrice($product);
        $size = $_POST['size'] ?? 'M';
        if ($size === 'L') {
            $price += 5000;
        } elseif ($size === 'S') {
            $price = max(0, $price - 5000);
        }
        $selectedToppings = (new ToppingModel($this->db))->selectedForCategory((int)$product['category_id'], $_POST['toppings'] ?? []);
        $toppings = implode(', ', array_column($selectedToppings, 'name'));
        $price += array_sum(array_map(static fn($topping) => (float)$topping['price'], $selectedToppings));
        $optionLabel = trim($_POST['option_label'] ?? '') ?: 'Lượng đường';
        Cart::add($product, $requestedQuantity, $size, $_POST['sugar'] ?? '100%', $toppings, $price, $optionLabel);
        flash('success', 'Đã thêm vào giỏ hàng.');
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $currentHost = $_SERVER['HTTP_HOST'] ?? '';
        if ($referer && (!$currentHost || parse_url($referer, PHP_URL_HOST) === $currentHost)) {
            header('Location: ' . $referer);
            exit;
        }
        redirect('product/detail/' . $product['id']);
    }

    public function update(): void
    {
        verify_csrf();
        $productModel = new ProductModel($this->db);
        $plannedByProduct = [];
        foreach ($_POST['quantity'] ?? [] as $key => $qty) {
            $item = Cart::items()[$key] ?? null;
            if (!$item) {
                continue;
            }
            $productId = (int)($item['product_id'] ?? 0);
            $requested = max(0, (int)$qty);
            $stock = $productModel->stockFor($productId);
            $remaining = max(0, $stock - ($plannedByProduct[$productId] ?? 0));
            $allowed = min($requested, $remaining);
            Cart::update($key, $allowed);
            $plannedByProduct[$productId] = ($plannedByProduct[$productId] ?? 0) + $allowed;
            if ($allowed < $requested) {
                flash('error', 'Một số món đã được giảm số lượng vì tồn kho không đủ.');
            }
        }
        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
            $items = [];
            foreach (Cart::items() as $key => $item) {
                $items[$key] = [
                    'quantity' => (int)($item['quantity'] ?? 0),
                    'unitPrice' => (float)($item['unit_price'] ?? $item['price'] ?? 0),
                ];
            }
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok' => true,
                'count' => Cart::count(),
                'subtotal' => Cart::total(),
                'shippingFee' => self::SHIPPING_FEE,
                'grandTotal' => Cart::total() + self::SHIPPING_FEE,
                'items' => $items,
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        redirect('cart');
    }

    public function remove(): void
    {
        verify_csrf();
        Cart::remove($_POST['key'] ?? '');
        redirect('cart');
    }

    public function checkout(): void
    {
        if (is_admin()) {
            flash('error', 'Admin không thể thanh toán đơn hàng.');
            redirect('admin');
        }
        if (!Cart::items()) {
            flash('error', 'Giỏ hàng đang trống.');
            redirect('menu');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            if (!current_user()) {
                $_POST['guest_name'] = trim($_POST['guest_name'] ?? '');
                $_POST['guest_email'] = trim($_POST['guest_email'] ?? '');
                $_POST['guest_phone'] = trim($_POST['guest_phone'] ?? '');
                if ($_POST['guest_name'] === '' || !filter_var($_POST['guest_email'], FILTER_VALIDATE_EMAIL) || $_POST['guest_phone'] === '') {
                    flash('error', 'Vui lòng nhập họ tên, email hợp lệ và số điện thoại để đặt hàng.');
                    redirect('cart/checkout');
                }
            } else {
                $_POST['guest_name'] = current_user()['full_name'] ?? '';
                $_POST['guest_email'] = current_user()['email'] ?? '';
                $_POST['guest_phone'] = current_user()['phone'] ?? '';
            }
            $items = Cart::items();
            $subtotal = Cart::total();
            $total = $subtotal + self::SHIPPING_FEE;
            try {
                $orderId = (new OrderModel($this->db))->create(current_user() ? (int)current_user()['id'] : null, $items, $total, $_POST);
            } catch (Throwable $e) {
                flash('error', $e->getMessage());
                redirect('cart');
            }
            $_SESSION['guest_order_ids'][] = $orderId;
            $mailUser = current_user() ?: ['email' => $_POST['guest_email'], 'full_name' => $_POST['guest_name']];
            Mailer::sendOrderConfirmation($mailUser, ['id' => $orderId, 'total_amount' => $total], $items);
            Cart::clear();
            flash('success', "Đặt hàng thành công. Mã đơn #$orderId");
            redirect("cart/orderConfirm/$orderId");
        }
        $subtotal = Cart::total();
        $this->view('cart/checkout', [
            'items' => Cart::items(),
            'total' => $subtotal,
            'shippingFee' => self::SHIPPING_FEE,
            'grandTotal' => $subtotal + self::SHIPPING_FEE,
            'title' => 'Thanh toán',
        ]);
    }

    public function orderConfirm(int $id): void
    {
        $guestAllowed = in_array($id, $_SESSION['guest_order_ids'] ?? [], true);
        if (!current_user() && !$guestAllowed) {
            redirect('account/login');
        }
        $order = (new OrderModel($this->db))->findWithItems($id, current_user() ? (int)current_user()['id'] : null);
        $this->view('cart/order_confirm', compact('order') + ['title' => 'Xác nhận đơn hàng']);
    }

    public function orderHistory(): void
    {
        $this->requireLogin();
        $orders = (new OrderModel($this->db))->byUser((int)current_user()['id']);
        $this->view('cart/history', compact('orders') + ['title' => 'Lịch sử đặt hàng']);
    }

    public function orderDetail(int $id): void
    {
        $this->requireLogin();
        $order = (new OrderModel($this->db))->findWithItems($id, (int)current_user()['id']);
        if (!$order) {
            http_response_code(404);
            exit('Không tìm thấy đơn hàng.');
        }
        $this->view('cart/order_detail', compact('order') + ['title' => 'Chi tiết đơn hàng']);
    }

    public function cancelOrder(int $id): void
    {
        $this->requireLogin();
        verify_csrf();
        try {
            $cancelled = (new OrderModel($this->db))->cancelByUser($id, (int)current_user()['id']);
            flash($cancelled ? 'success' : 'error', $cancelled ? 'Đã hủy đơn hàng.' : 'Chỉ có thể hủy đơn đang chờ xác nhận.');
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
        }
        redirect('cart/orderHistory');
    }
}
