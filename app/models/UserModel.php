<?php
class UserModel
{
    public function __construct(private PDO $db)
    {
        $this->ensurePasswordResetsTable();
    }

    public function findByEmail(string $email): ?array
    {
        $st = $this->db->prepare('SELECT * FROM users WHERE email=?');
        $st->execute([$email]);
        $u = $st->fetch();
        return $u ?: null;
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM users WHERE id=?');
        $st->execute([$id]);
        $u = $st->fetch();
        return $u ?: null;
    }

    public function create(array $data): int
    {
        $st = $this->db->prepare('INSERT INTO users(full_name,email,phone,password_hash,role) VALUES(?,?,?,?,?)');
        $st->execute([
            $data['full_name'],
            $data['email'],
            $data['phone'] ?? null,
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['role'] ?? 'user',
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function all(): array
    {
        return $this->db->query('SELECT id, full_name, email, phone, role, created_at FROM users ORDER BY id DESC')->fetchAll();
    }

    public function updateProfile(int $id, string $fullName, ?string $phone): void
    {
        $st = $this->db->prepare('UPDATE users SET full_name=?, phone=? WHERE id=?');
        $st->execute([$fullName, $phone, $id]);
    }

    public function updatePassword(int $id, string $password): void
    {
        $st = $this->db->prepare('UPDATE users SET password_hash=? WHERE id=?');
        $st->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public function createResetToken(string $email): string
    {
        $token = bin2hex(random_bytes(32));
        $st = $this->db->prepare('INSERT INTO password_resets(email, token, expires_at) VALUES(?,?,DATE_ADD(NOW(), INTERVAL 60 MINUTE))');
        $st->execute([$email, $token]);
        return $token;
    }

    public function findValidReset(string $token): ?array
    {
        $st = $this->db->prepare('SELECT * FROM password_resets WHERE token=? AND used=0 AND expires_at >= NOW() ORDER BY id DESC LIMIT 1');
        $st->execute([$token]);
        $reset = $st->fetch();
        return $reset ?: null;
    }

    public function markResetUsed(int $id): void
    {
        $st = $this->db->prepare('UPDATE password_resets SET used=1 WHERE id=?');
        $st->execute([$id]);
    }

    private function ensurePasswordResetsTable(): void
    {
        $this->db->exec(
            "CREATE TABLE IF NOT EXISTS password_resets (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(255) NOT NULL,
                token VARCHAR(64) NOT NULL UNIQUE,
                expires_at DATETIME NOT NULL,
                used TINYINT(1) NOT NULL DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )"
        );
    }
}
