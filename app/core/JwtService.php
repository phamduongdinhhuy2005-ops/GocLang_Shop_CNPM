<?php
final class JwtService
{
    private string $secret;
    private int $ttl;

    public function __construct()
    {
        $cfg = require __DIR__ . '/../config/app.php';
        $this->secret = $cfg['jwt_secret'];
        $this->ttl = (int)$cfg['jwt_ttl'];
    }

    public function issue(array $user): string
    {
        $header = ['typ' => 'JWT', 'alg' => 'HS256'];
        $payload = [
            'sub' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'iat' => time(),
            'exp' => time() + $this->ttl,
        ];
        $segments = [$this->b64(json_encode($header)), $this->b64(json_encode($payload))];
        $segments[] = $this->sign(implode('.', $segments));
        return implode('.', $segments);
    }

    public function verify(?string $token): ?array
    {
        if (!$token) {
            return null;
        }
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }
        [$h, $p, $s] = $parts;
        if (!hash_equals($this->sign("$h.$p"), $s)) {
            return null;
        }
        $payload = json_decode($this->b64decode($p), true);
        if (!$payload || ($payload['exp'] ?? 0) < time()) {
            return null;
        }
        return $payload;
    }

    private function sign(string $data): string
    {
        return $this->b64(hash_hmac('sha256', $data, $this->secret, true));
    }

    private function b64(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function b64decode(string $data): string
    {
        return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', (4 - strlen($data) % 4) % 4)) ?: '';
    }
}
