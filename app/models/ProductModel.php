<?php
class ProductModel
{
    public function __construct(private PDO $db)
    {
        $this->ensureProductColumns();
    }

    public function all(?int $categoryId = null, ?string $q = null): array
    {
        return $this->paginated($categoryId, $q, 1000, 0);
    }

    public function paginated(?int $categoryId = null, ?string $q = null, int $limit = 10, int $offset = 0, string $sort = ''): array
    {
        $sql = 'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id WHERE 1=1';
        $params = [];
        if ($categoryId) {
            $sql .= ' AND p.category_id = ?';
            $params[] = $categoryId;
        }
        if ($q) {
            $sql .= ' AND p.name LIKE ?';
            $params[] = "%$q%";
        }
        $sql .= ' ' . $this->orderBy($sort) . ' LIMIT ? OFFSET ?';
        $st = $this->db->prepare($sql);
        $position = 1;
        foreach ($params as $param) {
            $st->bindValue($position++, $param);
        }
        $st->bindValue($position++, max(1, $limit), PDO::PARAM_INT);
        $st->bindValue($position, max(0, $offset), PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public function countAll(?int $categoryId = null, ?string $q = null): int
    {
        $sql = 'SELECT COUNT(*) FROM products p WHERE 1=1';
        $params = [];
        if ($categoryId) {
            $sql .= ' AND p.category_id = ?';
            $params[] = $categoryId;
        }
        if ($q) {
            $sql .= ' AND p.name LIKE ?';
            $params[] = "%$q%";
        }
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return (int)$st->fetchColumn();
    }

    public function featured(): array
    {
        return $this->db->query('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id=p.category_id ORDER BY p.id LIMIT 10')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id=p.category_id WHERE p.id=?');
        $st->execute([$id]);
        $p = $st->fetch();
        return $p ?: null;
    }

    public function related(int $categoryId, int $excludeId, int $limit = 4): array
    {
        $st = $this->db->prepare(
            'SELECT p.*, c.name AS category_name
             FROM products p
             JOIN categories c ON c.id=p.category_id
             WHERE p.category_id=? AND p.id<>?
             ORDER BY p.is_on_sale DESC, p.id DESC
             LIMIT ?'
        );
        $st->bindValue(1, $categoryId, PDO::PARAM_INT);
        $st->bindValue(2, $excludeId, PDO::PARAM_INT);
        $st->bindValue(3, max(1, $limit), PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public function create(array $data): int
    {
        $st = $this->db->prepare('INSERT INTO products(name, description, price, image_url, main_image_2_url, sub_image_url, category_id, stock_quantity, is_on_sale, discount_percent) VALUES(?,?,?,?,?,?,?,?,?,?)');
        $st->execute([$data['name'], $data['description'], $data['price'], $data['image_url'], $data['main_image_2_url'], $data['sub_image_url'], $data['category_id'], $data['stock_quantity'] ?? 0, $data['is_on_sale'] ?? 0, $data['discount_percent'] ?: null]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $st = $this->db->prepare('UPDATE products SET name=?, description=?, price=?, image_url=?, main_image_2_url=?, sub_image_url=?, category_id=?, stock_quantity=?, is_on_sale=?, discount_percent=? WHERE id=?');
        $st->execute([$data['name'], $data['description'], $data['price'], $data['image_url'], $data['main_image_2_url'], $data['sub_image_url'], $data['category_id'], $data['stock_quantity'] ?? 0, $data['is_on_sale'] ?? 0, $data['discount_percent'] ?: null, $id]);
    }

    public function delete(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM products WHERE id=?');
        $st->execute([$id]);
    }

    public function salePrice(array $p): float
    {
        if (!empty($p['is_on_sale']) && (float)($p['discount_percent'] ?? 0) > 0) {
            return round((float)$p['price'] * (1 - (float)$p['discount_percent'] / 100));
        }
        return (float)$p['price'];
    }

    private function orderBy(string $sort): string
    {
        return match ($sort) {
            'price_asc' => 'ORDER BY p.price ASC, p.id DESC',
            'price_desc' => 'ORDER BY p.price DESC, p.id DESC',
            'name_asc' => 'ORDER BY p.name ASC, p.id DESC',
            'newest' => 'ORDER BY p.created_at DESC, p.id DESC',
            default => 'ORDER BY p.id DESC',
        };
    }

    public function stockFor(int $id): int
    {
        $st = $this->db->prepare('SELECT stock_quantity FROM products WHERE id=?');
        $st->execute([$id]);
        return max(0, (int)($st->fetchColumn() ?: 0));
    }

    private function ensureProductColumns(): void
    {
        foreach (['main_image_2_url', 'sub_image_url'] as $column) {
            try {
                $this->db->query("SELECT $column FROM products LIMIT 1");
            } catch (PDOException) {
                $this->db->exec("ALTER TABLE products ADD COLUMN $column VARCHAR(2048) NULL AFTER image_url");
            }
            $this->db->exec("UPDATE products SET $column = image_url WHERE ($column IS NULL OR $column = '') AND image_url IS NOT NULL AND image_url <> ''");
        }
        try {
            $this->db->query('SELECT stock_quantity FROM products LIMIT 1');
        } catch (PDOException) {
            $this->db->exec('ALTER TABLE products ADD COLUMN stock_quantity INT NOT NULL DEFAULT 20 AFTER category_id');
        }
    }
}
