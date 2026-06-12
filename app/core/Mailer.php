<?php
final class Mailer
{
    public static function send(string $to, string $subject, string $htmlBody): bool
    {
        $to = trim($to);
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            if (class_exists(\PHPMailer\PHPMailer\PHPMailer::class) && getenv('SMTP_HOST')) {
                return self::sendWithPhpMailer($to, $subject, $htmlBody);
            }

            $sent = self::sendWithNativeMail($to, $subject, $htmlBody);
            if (!$sent) {
                self::writeLog($to, $subject, $htmlBody);
            }
            return $sent;
        } catch (Throwable) {
            self::writeLog($to, $subject, $htmlBody);
            return false;
        }
    }

    public static function sendOrderConfirmation(array $user, array $order, array $items): bool
    {
        $lines = '';
        foreach ($items as $item) {
            $name = e($item['name'] ?? 'Sản phẩm');
            $qty = (int)($item['quantity'] ?? 0);
            $amount = money((float)($item['unit_price'] ?? $item['price'] ?? 0) * $qty);
            $lines .= "<li><strong>{$name}</strong> × {$qty} - {$amount}</li>";
        }

        $orderId = (int)$order['id'];
        $total = money($order['total_amount'] ?? 0);
        $body = "
            <h2>Góc Lặng đã nhận đơn #{$orderId}</h2>
            <p>Cảm ơn bạn đã đặt hàng. Chúng mình sẽ xác nhận trong thời gian sớm nhất.</p>
            <ul>{$lines}</ul>
            <p><strong>Tổng thanh toán:</strong> {$total}</p>
        ";

        return self::send($user['email'] ?? '', "Góc Lặng - Xác nhận đơn hàng #{$orderId}", $body);
    }

    public static function sendBookingConfirmation(array $booking): bool
    {
        $body = "
            <h2>Góc Lặng đã nhận yêu cầu đặt chỗ</h2>
            <p>Ngày: <strong>" . e($booking['booking_date'] ?? '') . "</strong></p>
            <p>Giờ: <strong>" . e($booking['booking_time'] ?? '') . "</strong></p>
            <p>Số khách: <strong>" . (int)($booking['guest_count'] ?? 1) . "</strong></p>
            <p>Chúng mình sẽ xác nhận sớm.</p>
        ";

        return self::send($booking['email'] ?? '', 'Góc Lặng - Xác nhận yêu cầu đặt chỗ', $body);
    }

    private static function sendWithPhpMailer(string $to, string $subject, string $htmlBody): bool
    {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = getenv('SMTP_HOST');
        $mail->SMTPAuth = true;
        $mail->Username = getenv('SMTP_USER') ?: '';
        $mail->Password = getenv('SMTP_PASS') ?: '';
        $mail->SMTPSecure = getenv('SMTP_SECURE') ?: 'tls';
        $mail->Port = (int)(getenv('SMTP_PORT') ?: 587);
        $mail->CharSet = 'UTF-8';
        $mail->setFrom(getenv('MAIL_FROM') ?: 'hello@goclang.vn', getenv('MAIL_FROM_NAME') ?: 'Góc Lặng Cafe');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        return $mail->send();
    }

    private static function sendWithNativeMail(string $to, string $subject, string $htmlBody): bool
    {
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . (getenv('MAIL_FROM_NAME') ?: 'Góc Lặng Cafe') . ' <' . (getenv('MAIL_FROM') ?: 'hello@goclang.vn') . '>',
        ];
        return @mail($to, $subject, $htmlBody, implode("\r\n", $headers));
    }

    private static function writeLog(string $to, string $subject, string $htmlBody): void
    {
        $dir = __DIR__ . '/../storage';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $entry = '[' . date('Y-m-d H:i:s') . "] To: {$to} | Subject: {$subject}\n" . strip_tags($htmlBody) . "\n\n";
        file_put_contents($dir . '/mail.log', $entry, FILE_APPEND);
    }
}
