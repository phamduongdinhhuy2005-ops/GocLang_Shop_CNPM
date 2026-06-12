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
            [$data, $errors] = $this->validatedBooking();
            if ($errors) {
                $this->view('booking/index', [
                    'title' => 'Đặt chỗ',
                    'errors' => $errors,
                    'old' => $data,
                ]);
                return;
            }
            (new BookingModel($this->db))->create($data, current_user()['id'] ?? null);
            Mailer::sendBookingConfirmation($data);
            flash('success', 'Đã gửi yêu cầu đặt chỗ. Góc Lặng sẽ xác nhận sớm.');
            redirect('booking/myBookings');
        }
        $this->view('booking/index', ['title' => 'Đặt chỗ', 'errors' => [], 'old' => []]);
    }

    public function myBookings(): void
    {
        $this->requireLogin();
        $bookings = (new BookingModel($this->db))->byUser((int)current_user()['id'], current_user()['email']);
        $this->view('booking/my_bookings', compact('bookings') + ['title' => 'Lịch đặt chỗ']);
    }

    public function delete(int $id): void
    {
        $this->requireLogin();
        verify_csrf();
        $deleted = (new BookingModel($this->db))->deletePendingForUser(
            $id,
            (int)current_user()['id'],
            current_user()['email']
        );

        flash(
            $deleted ? 'success' : 'error',
            $deleted
                ? 'Đã xóa lịch đặt chỗ đang chờ xác nhận.'
                : 'Chỉ có thể xóa lịch đặt chỗ của bạn khi chưa được xác nhận.'
        );
        redirect('booking/myBookings');
    }

    private function validatedBooking(): array
    {
        $data = [
            'full_name' => $this->cleanText($_POST['full_name'] ?? ''),
            'phone' => $this->cleanText($_POST['phone'] ?? ''),
            'email' => $this->cleanText($_POST['email'] ?? ''),
            'booking_date' => trim($_POST['booking_date'] ?? ''),
            'booking_time' => trim($_POST['booking_time'] ?? ''),
            'guest_count' => (int)($_POST['guest_count'] ?? 0),
            'occasion' => $this->cleanText($_POST['occasion'] ?? ''),
            'special_request' => $this->cleanText($_POST['special_request'] ?? ''),
        ];
        $errors = [];

        if ($this->textLength($data['full_name']) < 2 || $this->textLength($data['full_name']) > 80) {
            $errors[] = 'Họ tên cần từ 2 đến 80 ký tự.';
        }
        if (!preg_match('/^[0-9+\s.-]{8,20}$/', $data['phone'])) {
            $errors[] = 'Số điện thoại cần từ 8 đến 20 ký tự và chỉ gồm số, dấu +, dấu chấm hoặc gạch ngang.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || $this->textLength($data['email']) > 120) {
            $errors[] = 'Email không hợp lệ hoặc quá dài.';
        }

        $bookingDate = DateTimeImmutable::createFromFormat('!Y-m-d', $data['booking_date']);
        $dateErrors = DateTimeImmutable::getLastErrors();
        if (!$bookingDate || ($dateErrors && ($dateErrors['warning_count'] || $dateErrors['error_count']))) {
            $errors[] = 'Ngày đặt chỗ không hợp lệ.';
        } else {
            $today = new DateTimeImmutable('today');
            if ($bookingDate < $today) {
                $errors[] = 'Không thể đặt chỗ vào ngày đã qua.';
            }
        }

        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $data['booking_time'])) {
            $errors[] = 'Giờ đặt chỗ không hợp lệ.';
        } elseif ($data['booking_time'] > '19:30') {
            $errors[] = 'Góc Lặng nhận order cuối lúc 19:30, vui lòng chọn thời gian sớm hơn.';
        }
        if ($data['guest_count'] < 1 || $data['guest_count'] > 12) {
            $errors[] = 'Số khách chỉ được từ 1 đến 12 người.';
        }
        if ($this->textLength($data['occasion']) > 80) {
            $errors[] = 'Dịp đặt chỗ tối đa 80 ký tự.';
        }
        if ($this->textLength($data['special_request']) > 300) {
            $errors[] = 'Yêu cầu thêm tối đa 300 ký tự.';
        }

        $data['occasion'] = $data['occasion'] !== '' ? $data['occasion'] : null;
        $data['special_request'] = $data['special_request'] !== '' ? $data['special_request'] : null;
        return [$data, $errors];
    }

    private function cleanText(string $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', $value) ?? '');
    }

    private function textLength(?string $value): int
    {
        $value ??= '';
        return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    }
}
