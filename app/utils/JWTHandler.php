<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

final class JWTHandler
{
    private string $secret;
    private int $ttl;

    public function __construct()
    {
        $cfg = require __DIR__ . '/../config/app.php';
        $this->secret = $cfg['jwt_secret'];
        $this->ttl = (int)$cfg['jwt_ttl'];
    }

    public function encode(array $user): string
    {
        $now = time();
        return JWT::encode([
            'sub' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'iat' => $now,
            'exp' => $now + $this->ttl,
        ], $this->secret, 'HS256');
    }

    public function decode(?string $jwt): ?array
    {
        if (!$jwt) {
            return null;
        }

        try {
            return (array)JWT::decode($jwt, new Key($this->secret, 'HS256'));
        } catch (Throwable) {
            return null;
        }
    }
}
