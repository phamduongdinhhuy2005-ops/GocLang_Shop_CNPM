<?php
class ToppingModel
{
    public function __construct(private PDO $db)
    {
        $this->ensureTable();
        $this->seedDefaultsIfEmpty();
    }

    public function groupedByCategory(): array
    {
        $rows = $this->db->query('SELECT * FROM toppings ORDER BY category_id, sort_order, id')->fetchAll();
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[(int)$row['category_id']][] = $row;
        }
        return $grouped;
    }

    public function forCategory(int $categoryId, bool $activeOnly = true): array
    {
        $sql = 'SELECT * FROM toppings WHERE category_id = ?';
        if ($activeOnly) {
            $sql .= ' AND active = 1';
        }
        $sql .= ' ORDER BY sort_order, id';
        $st = $this->db->prepare($sql);
        $st->execute([$categoryId]);
        return $st->fetchAll();
    }

    public function selectedForCategory(int $categoryId, array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (!$ids) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $params = array_merge([$categoryId], $ids);
        $st = $this->db->prepare("SELECT * FROM toppings WHERE category_id = ? AND active = 1 AND id IN ($placeholders) ORDER BY sort_order, id");
        $st->execute($params);
        return $st->fetchAll();
    }

    public function create(int $categoryId, string $name, float $price, int $sortOrder = 0): int
    {
        $st = $this->db->prepare('INSERT INTO toppings(category_id, name, price, sort_order, active) VALUES(?,?,?,?,1)');
        $st->execute([$categoryId, $name, $price, $sortOrder]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, string $name, float $price, int $sortOrder, int $active): void
    {
        $st = $this->db->prepare('UPDATE toppings SET name=?, price=?, sort_order=?, active=? WHERE id=?');
        $st->execute([$name, $price, $sortOrder, $active, $id]);
    }

    public function delete(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM toppings WHERE id=?');
        $st->execute([$id]);
    }

    private function ensureTable(): void
    {
        $this->db->exec(
            "CREATE TABLE IF NOT EXISTS toppings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                category_id INT NOT NULL,
                name VARCHAR(100) NOT NULL,
                price DECIMAL(18,2) NOT NULL DEFAULT 0,
                sort_order INT NOT NULL DEFAULT 0,
                active TINYINT(1) NOT NULL DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_toppings_categories FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
            )"
        );
    }

    private function seedDefaultsIfEmpty(): void
    {
        if ((int)$this->db->query('SELECT COUNT(*) FROM toppings')->fetchColumn() > 0) {
            return;
        }

        $categories = $this->db->query('SELECT id, name FROM categories')->fetchAll();
        foreach ($categories as $category) {
            $name = function_exists('mb_strtolower') ? mb_strtolower($category['name'], 'UTF-8') : strtolower($category['name']);
            $items = [];
            if (str_contains($name, 'trà') || str_contains($name, 'tra')) {
                $items = [
                    ['Trân châu', 7000, 1],
                    ['Thạch cafe', 7000, 2],
                ];
            } elseif (str_contains($name, 'cà phê') || str_contains($name, 'ca phe')) {
                $items = [
                    ['Kem sữa', 7000, 1],
                    ['Trân châu', 7000, 2],
                ];
            }
            if (!$items && (int)$category['id'] === 1) {
                $items = [
                    ['Trân châu', 7000, 1],
                    ['Thạch cafe', 7000, 2],
                ];
            } elseif (!$items && (int)$category['id'] === 2) {
                $items = [
                    ['Kem sữa', 7000, 1],
                    ['Trân châu', 7000, 2],
                ];
            }

            foreach ($items as [$itemName, $price, $sortOrder]) {
                $this->create((int)$category['id'], $itemName, $price, $sortOrder);
            }
        }
    }
}
