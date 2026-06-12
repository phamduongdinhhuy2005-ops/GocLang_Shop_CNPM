<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $products = (new ProductModel($this->db))->featured();
        $this->view('home/index', ['products' => $products, 'title' => 'Góc Lặng - Nơi dừng chân giữa ngày']);
    }

    public function story(): void
    {
        $this->view('home/story', ['title' => 'Câu chuyện']);
    }

    public function privacy(): void
    {
        $this->view('home/privacy', ['title' => 'Chính sách']);
    }

    public function subscribe(): void
    {
        verify_csrf();
        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Email không hợp lệ.');
            redirect('');
        }
        $st = $this->db->prepare('INSERT IGNORE INTO subscribers(email) VALUES(?)');
        $st->execute([$email]);
        flash('success', 'Cảm ơn bạn đã theo dõi Góc Lặng.');
        redirect('');
    }
}
