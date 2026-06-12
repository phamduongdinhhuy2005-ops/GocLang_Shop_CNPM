<?php
class BookingModel
{
    public function __construct(private PDO $db) {}

    public function create(array $data, ?int $userId): int
    {
        $st = $this->db->prepare('INSERT INTO bookings(user_id,full_name,email,phone,booking_date,booking_time,guest_count,occasion,special_request,status) VALUES(?,?,?,?,?,?,?,?,?,?)');
        $st->execute([$userId, $data['full_name'], $data['email'], $data['phone'], $data['booking_date'], $data['booking_time'], $data['guest_count'], $data['occasion'] ?? null, $data['special_request'] ?? null, 'Pending']);
        return (int)$this->db->lastInsertId();
    }

    public function byUser(int $userId, string $email): array
    {
        $st = $this->db->prepare('SELECT * FROM bookings WHERE user_id=? OR email=? ORDER BY booking_date DESC, booking_time DESC');
        $st->execute([$userId, $email]);
        return $st->fetchAll();
    }

    public function deletePendingForUser(int $id, int $userId, string $email): bool
    {
        $st = $this->db->prepare("DELETE FROM bookings WHERE id=? AND status='Pending' AND (user_id=? OR email=?)");
        $st->execute([$id, $userId, $email]);
        return $st->rowCount() > 0;
    }

    public function all(): array
    {
        return $this->db->query('SELECT b.*, u.full_name AS user_name FROM bookings b LEFT JOIN users u ON u.id=b.user_id ORDER BY b.id DESC')->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        $st = $this->db->prepare('UPDATE bookings SET status=? WHERE id=?');
        $st->execute([$status, $id]);
    }
}
