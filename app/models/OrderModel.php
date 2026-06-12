<?php
class OrderModel
{
    public function __construct(private PDO $db)
    {
        $this->ensureGuestColumns();
    }

    public function create(?int $userId, array $cart, float $total, array $data): int
    {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare('INSERT INTO orders(user_id,guest_name,guest_email,guest_phone,total_amount,note,shipping_address,payment_method,status) VALUES(?,?,?,?,?,?,?,?,?)');
            $st->execute([
                $userId,
                trim($data['guest_name'] ?? ''),
                trim($data['guest_email'] ?? ''),
                trim($data['guest_phone'] ?? ''),
                $total,
                $data['note'] ?? null,
                $data['shipping_address'] ?? null,
                $data['payment_method'] ?? 'COD',
                'Pending',
            ]);
            $orderId = (int)$this->db->lastInsertId();
            $detail = $this->db->prepare('INSERT INTO order_details(order_id,product_id,quantity,unit_price,item_note) VALUES(?,?,?,?,?)');
            $stock = $this->db->prepare('UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?');
            foreach ($cart as $item) {
                $quantity = (int)$item['quantity'];
                $stock->execute([$quantity, $item['product_id'], $quantity]);
                if ($stock->rowCount() === 0) {
                    throw new RuntimeException('Số lượng tồn kho không đủ cho ' . ($item['name'] ?? 'sản phẩm') . '.');
                }
                $optionLabel = $item['option_label'] ?? 'Lượng đường';
                $note = 'Size: ' . $item['size'] . ' | ' . $optionLabel . ': ' . $item['sugar'] . ($item['toppings'] ? ' | Topping: ' . $item['toppings'] : '');
                $detail->execute([$orderId, $item['product_id'], $quantity, $item['unit_price'], $note]);
            }
            $this->db->commit();
            return $orderId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function byUser(int $userId): array
    {
        $st = $this->db->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC');
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    public function all(): array
    {
        return $this->db->query('SELECT o.*, COALESCE(u.full_name, o.guest_name) AS full_name, COALESCE(u.email, o.guest_email) AS email FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.id DESC')->fetchAll();
    }

    public function countFiltered(array $filters = []): int
    {
        [$where, $params] = $this->orderFilters($filters);
        $st = $this->db->prepare("SELECT COUNT(*) FROM orders o LEFT JOIN users u ON u.id=o.user_id $where");
        $st->execute($params);
        return (int)$st->fetchColumn();
    }

    public function paginatedFiltered(array $filters = [], int $limit = 12, int $offset = 0): array
    {
        [$where, $params] = $this->orderFilters($filters);
        $st = $this->db->prepare("SELECT o.*, COALESCE(u.full_name, o.guest_name) AS full_name, COALESCE(u.email, o.guest_email) AS email FROM orders o LEFT JOIN users u ON u.id=o.user_id $where ORDER BY o.id DESC LIMIT ? OFFSET ?");
        $position = 1;
        foreach ($params as $param) {
            $st->bindValue($position++, $param);
        }
        $st->bindValue($position++, max(1, $limit), PDO::PARAM_INT);
        $st->bindValue($position, max(0, $offset), PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public function findWithItems(int $id, ?int $userId = null): ?array
    {
        $sql = 'SELECT * FROM orders WHERE id=?';
        $params = [$id];
        if ($userId) {
            $sql .= ' AND user_id=?';
            $params[] = $userId;
        }
        $st = $this->db->prepare($sql);
        $st->execute($params);
        $order = $st->fetch();
        if (!$order) {
            return null;
        }
        $items = $this->db->prepare('SELECT od.*, p.name, p.image_url FROM order_details od JOIN products p ON p.id=od.product_id WHERE od.order_id=?');
        $items->execute([$id]);
        $order['items'] = $items->fetchAll();
        return $order;
    }

    public function findAdminWithItems(int $id): ?array
    {
        $st = $this->db->prepare('SELECT o.*, COALESCE(u.full_name, o.guest_name) AS full_name, COALESCE(u.email, o.guest_email) AS email, COALESCE(u.phone, o.guest_phone) AS phone FROM orders o LEFT JOIN users u ON u.id=o.user_id WHERE o.id=?');
        $st->execute([$id]);
        $order = $st->fetch();
        if (!$order) {
            return null;
        }
        $items = $this->db->prepare('SELECT od.*, p.name, p.image_url FROM order_details od JOIN products p ON p.id=od.product_id WHERE od.order_id=?');
        $items->execute([$id]);
        $order['items'] = $items->fetchAll();
        return $order;
    }

    public function updateStatus(int $id, string $status): void
    {
        $this->db->beginTransaction();
        try {
            $current = $this->db->prepare('SELECT status FROM orders WHERE id=? FOR UPDATE');
            $current->execute([$id]);
            $oldStatus = $current->fetchColumn();
            if (!$oldStatus) {
                throw new RuntimeException('Không tìm thấy đơn hàng.');
            }
            if ($oldStatus !== $status) {
                if ($status === 'Cancelled' && $oldStatus !== 'Cancelled') {
                    $this->restoreStockForOrder($id);
                } elseif ($oldStatus === 'Cancelled' && $status !== 'Cancelled') {
                    $this->decreaseStockForOrder($id);
                }
            }
            $st = $this->db->prepare('UPDATE orders SET status=? WHERE id=?');
            $st->execute([$status, $id]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function cancelByUser(int $id, int $userId): bool
    {
        $this->db->beginTransaction();
        try {
            $order = $this->db->prepare("SELECT id FROM orders WHERE id=? AND user_id=? AND status='Pending' FOR UPDATE");
            $order->execute([$id, $userId]);
            if (!$order->fetch()) {
                $this->db->rollBack();
                return false;
            }
            $this->restoreStockForOrder($id);
            $st = $this->db->prepare("UPDATE orders SET status='Cancelled' WHERE id=? AND user_id=? AND status='Pending'");
            $st->execute([$id, $userId]);
            $this->db->commit();
            return $st->rowCount() > 0;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    private function orderItemsForStock(int $orderId): array
    {
        $st = $this->db->prepare('SELECT product_id, quantity FROM order_details WHERE order_id=?');
        $st->execute([$orderId]);
        return $st->fetchAll();
    }

    private function restoreStockForOrder(int $orderId): void
    {
        $st = $this->db->prepare('UPDATE products SET stock_quantity = stock_quantity + ? WHERE id = ?');
        foreach ($this->orderItemsForStock($orderId) as $item) {
            $st->execute([(int)$item['quantity'], (int)$item['product_id']]);
        }
    }

    private function decreaseStockForOrder(int $orderId): void
    {
        $st = $this->db->prepare('UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?');
        foreach ($this->orderItemsForStock($orderId) as $item) {
            $quantity = (int)$item['quantity'];
            $st->execute([$quantity, (int)$item['product_id'], $quantity]);
            if ($st->rowCount() === 0) {
                throw new RuntimeException('Không đủ tồn kho để kích hoạt lại đơn hàng.');
            }
        }
    }

    private function orderFilters(array $filters): array
    {
        $where = [];
        $params = [];
        if (!empty($filters['status'])) {
            $where[] = 'o.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'DATE(o.order_date) >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'DATE(o.order_date) <= ?';
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['q'])) {
            $where[] = '(o.id = ? OR COALESCE(u.full_name, o.guest_name) LIKE ? OR COALESCE(u.email, o.guest_email) LIKE ?)';
            $params[] = ctype_digit((string)$filters['q']) ? (int)$filters['q'] : 0;
            $params[] = '%' . $filters['q'] . '%';
            $params[] = '%' . $filters['q'] . '%';
        }

        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }

    private function ensureGuestColumns(): void
    {
        try {
            if ($this->db->query("SHOW TABLES LIKE 'orders'")->rowCount() === 0) {
                return;
            }
        } catch (PDOException) {
            return;
        }
        $columns = [
            'guest_name' => "ALTER TABLE orders ADD COLUMN guest_name VARCHAR(100) NULL AFTER user_id",
            'guest_email' => "ALTER TABLE orders ADD COLUMN guest_email VARCHAR(255) NULL AFTER guest_name",
            'guest_phone' => "ALTER TABLE orders ADD COLUMN guest_phone VARCHAR(20) NULL AFTER guest_email",
        ];
        foreach ($columns as $column => $sql) {
            try {
                $this->db->query("SELECT $column FROM orders LIMIT 1");
            } catch (PDOException) {
                $this->db->exec($sql);
            }
        }
        try {
            $info = $this->db->query("SHOW COLUMNS FROM orders LIKE 'user_id'")->fetch();
            if ($info && strtoupper((string)$info['Null']) === 'NO') {
                $this->db->exec('ALTER TABLE orders MODIFY user_id INT NULL');
            }
        } catch (PDOException) {
            // Keep checkout usable on partially imported databases; normal queries will surface real errors.
        }
    }
}
