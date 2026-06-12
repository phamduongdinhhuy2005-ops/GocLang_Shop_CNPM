<?php
class AuthApiController extends Controller
{
    public function GET(...$params): void
    {
        $payload = $this->requireJwt();
        $user = (new UserModel($this->db))->find((int)($payload['sub'] ?? 0));
        if (!$user) {
            $this->json(['message' => 'Tài khoản trong JWT không còn tồn tại.'], 401);
        }

        $this->json([
            'valid' => true,
            'user' => [
                'id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role'],
                'full_name' => $user['full_name'],
            ],
            'expires_at' => date(DATE_ATOM, (int)$payload['exp']),
        ]);
    }

    public function POST(...$params): void
    {
        $data = $this->input();
        $user = (new UserModel($this->db))->findByEmail(trim($data['email'] ?? ''));
        if (!$user || !password_verify($data['password'] ?? '', $user['password_hash'])) {
            $this->json(['message' => 'Email hoặc mật khẩu không đúng.'], 401);
        }
        $this->json([
            'token' => (new JwtService())->issue($user),
            'user' => ['id' => $user['id'], 'email' => $user['email'], 'role' => $user['role']],
        ]);
    }
}
