<?php
class CategoryModel
{
    public function __construct(private PDO $db) {}

    public function all(): array
    {
        return $this->db->query('SELECT * FROM categories ORDER BY id')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM categories WHERE id=?');
        $st->execute([$id]);
        $category = $st->fetch();
        return $category ?: null;
    }

    public function create(string $name): int
    {
        $st = $this->db->prepare('INSERT INTO categories(name) VALUES(?)');
        $st->execute([$name]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, string $name): bool
    {
        $st = $this->db->prepare('UPDATE categories SET name=? WHERE id=?');
        $st->execute([$name, $id]);
        return $st->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $st = $this->db->prepare('DELETE FROM categories WHERE id=?');
        $st->execute([$id]);
        return $st->rowCount() > 0;
    }
}
