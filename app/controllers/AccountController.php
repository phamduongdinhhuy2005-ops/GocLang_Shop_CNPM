<?php
class AccountController extends Controller
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $user = (new UserModel($this->db))->findByEmail(trim($_POST['email'] ?? ''));
            if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
                $_SESSION['user'] = ['id' => $user['id'], 'full_name' => $user['full_name'], 'email' => $user['email'], 'role' => $user['role'], 'phone' => $user['phone']];
                redirect(is_admin() ? 'admin' : '');
            }
            flash('error', 'Email hoặc mật khẩu không đúng.');
        }
        $this->view('account/login', ['title' => 'Đăng nhập']);
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
                flash('error', 'Email không hợp lệ hoặc mật khẩu dưới 6 ký tự.');
            } elseif ((new UserModel($this->db))->findByEmail($email)) {
                flash('error', 'Email đã tồn tại.');
            } else {
                $id = (new UserModel($this->db))->create([
                    'full_name' => trim($_POST['full_name'] ?? ''),
                    'email' => $email,
                    'phone' => trim($_POST['phone'] ?? ''),
                    'password' => $password,
                    'role' => 'user',
                ]);
                $_SESSION['user'] = ['id' => $id, 'full_name' => $_POST['full_name'], 'email' => $email, 'role' => 'user', 'phone' => $_POST['phone'] ?? ''];
                redirect('');
            }
        }
        $this->view('account/register', ['title' => 'Đăng ký']);
    }

    public function logout(): void
    {
        verify_csrf();
        unset($_SESSION['user']);
        redirect('');
    }

    public function userAccount(): void
    {
        $this->requireLogin();
        $orders = (new OrderModel($this->db))->byUser((int)current_user()['id']);
        $bookings = (new BookingModel($this->db))->byUser((int)current_user()['id'], current_user()['email']);
        $this->view('account/user_account', compact('orders', 'bookings') + ['title' => 'Tài khoản']);
    }

    public function forgot(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $email = trim($_POST['email'] ?? '');
            $userModel = new UserModel($this->db);
            $user = filter_var($email, FILTER_VALIDATE_EMAIL) ? $userModel->findByEmail($email) : null;
            if ($user) {
                $token = $userModel->createResetToken($email);
                $link = url('account/reset/' . $token);
                @mail($email, 'Dat lai mat khau Goc Lang', "Mo lien ket sau de dat lai mat khau: $link");
                flash('success', 'Đã tạo liên kết đặt lại mật khẩu. Môi trường local: ' . $link);
            } else {
                flash('success', 'Nếu email tồn tại, chúng mình sẽ gửi hướng dẫn đặt lại mật khẩu.');
            }
            redirect('account/forgot');
        }
        $this->view('account/forgot', ['title' => 'Quên mật khẩu']);
    }

    public function reset(string $token): void
    {
        $userModel = new UserModel($this->db);
        $reset = $userModel->findValidReset($token);
        if (!$reset) {
            flash('error', 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.');
            redirect('account/login');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['password_confirm'] ?? '';
            if (strlen($password) < 6 || $password !== $confirm) {
                flash('error', 'Mật khẩu mới cần ít nhất 6 ký tự và trùng với xác nhận.');
            } else {
                $user = $userModel->findByEmail($reset['email']);
                if ($user) {
                    $userModel->updatePassword((int)$user['id'], $password);
                    $userModel->markResetUsed((int)$reset['id']);
                    flash('success', 'Đã đặt lại mật khẩu. Bạn có thể đăng nhập bằng mật khẩu mới.');
                    redirect('account/login');
                }
            }
        }
        $this->view('account/reset', compact('token') + ['title' => 'Đặt lại mật khẩu']);
    }

    public function editProfile(): void
    {
        $this->requireLogin();
        $userModel = new UserModel($this->db);
        $user = $userModel->find((int)current_user()['id']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $mode = $_POST['mode'] ?? 'profile';
            if ($mode === 'password') {
                $old = $_POST['current_password'] ?? '';
                $password = $_POST['password'] ?? '';
                $confirm = $_POST['password_confirm'] ?? '';
                if (!$user || !password_verify($old, $user['password_hash'])) {
                    flash('error', 'Mật khẩu cũ không đúng.');
                } elseif (strlen($password) < 6 || $password !== $confirm) {
                    flash('error', 'Mật khẩu mới cần ít nhất 6 ký tự và trùng với xác nhận.');
                } else {
                    $userModel->updatePassword((int)$user['id'], $password);
                    flash('success', 'Đã đổi mật khẩu.');
                    redirect('account/editProfile');
                }
            } else {
                $fullName = trim($_POST['full_name'] ?? '');
                $phone = trim($_POST['phone'] ?? '');
                if ($fullName === '') {
                    flash('error', 'Vui lòng nhập họ tên.');
                } else {
                    $userModel->updateProfile((int)$user['id'], $fullName, $phone ?: null);
                    $_SESSION['user']['full_name'] = $fullName;
                    $_SESSION['user']['phone'] = $phone;
                    flash('success', 'Đã cập nhật hồ sơ.');
                    redirect('account/userAccount');
                }
            }
        }
        $this->view('account/edit_profile', compact('user') + ['title' => 'Chỉnh sửa hồ sơ']);
    }
}
