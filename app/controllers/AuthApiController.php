<?php
class AuthApiController extends Controller
{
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
