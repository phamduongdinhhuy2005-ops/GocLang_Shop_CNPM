<?php
class BookingController extends Controller
{
    public function index(): void
    {
        if (is_admin()) {
            flash('error', 'Admin không sử dụng chức năng đặt chỗ.');
            redirect('admin');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            (new BookingModel($this->db))->create($_POST, current_user()['id'] ?? null);
            Mailer::sendBookingConfirmation($_POST);
            flash('success', 'Đã gửi yêu cầu đặt chỗ. Góc Lặng sẽ xác nhận sớm.');
            redirect('booking/myBookings');
        }
        $this->view('booking/index', ['title' => 'Đặt chỗ']);
    }

    public function myBookings(): void
    {
        $this->requireLogin();
        $bookings = (new BookingModel($this->db))->byUser((int)current_user()['id'], current_user()['email']);
        $this->view('booking/my_bookings', compact('bookings') + ['title' => 'Lịch đặt chỗ']);
    }
}
