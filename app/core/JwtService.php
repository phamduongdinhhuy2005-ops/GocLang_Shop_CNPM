<?php
require_once __DIR__ . '/../utils/JWTHandler.php';

final class JwtService
{
    private JWTHandler $handler;

    public function __construct()
    {
        $this->handler = new JWTHandler();
    }

    public function issue(array $user): string
    {
        return $this->handler->encode($user);
    }

    public function verify(?string $token): ?array
    {
        return $this->handler->decode($token);
    }
}
