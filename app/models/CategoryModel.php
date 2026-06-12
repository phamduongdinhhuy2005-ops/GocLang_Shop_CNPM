<?php
class CategoryModel
{
    public function __construct(private PDO $db) {}

    public function all(): array
    {
        return $this->db->query('SELECT * FROM categories ORDER BY id')->fetchAll();
    }

    public function create(string $name): void
    {
        $st = $this->db->prepare('INSERT INTO categories(name) VALUES(?)');
        $st->execute([$name]);
    }

    public function update(int $id, string $name): void
    {
        $st = $this->db->prepare('UPDATE categories SET name=? WHERE id=?');
        $st->execute([$name, $id]);
    }

    public function delete(int $id): void
    {
        $st = $this->db->prepare('DELETE FROM categories WHERE id=?');
        $st->execute([$id]);
    }
}

