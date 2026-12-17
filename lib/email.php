<?php
/**
 * Email Service — sends booking confirmations and AWB receipts
 * Supports both PHP mail() and SMTP (via PHPMailer)
 */

// Try to load PHPMailer (optional for SMTP support)
$usePhpMailer = false;
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
    $usePhpMailer = class_exists('PHPMailer\PHPMailer\PHPMailer');
}

class EmailService
{
    private $from;
    private $fromName;
    private $replyTo;
    private $adminEmail;
    private $usePhpMailer;

    public function __construct()
    {
        global $usePhpMailer;

        $this->fromName     = 'Careygo Logistics';
        $this->from         = env('CGO_EMAIL_FROM', 'noreply@careygo.in');
        $this->replyTo      = env('CGO_EMAIL_REPLY', 'support@careygo.in');
        $this->adminEmail   = ADMIN_EMAIL;
        $this->usePhpMailer = $usePhpMailer;
    }

    /**
     * Send booking confirmation to sender (customer)
     */
    public function sendSenderConfirmation(array $customer, array $shipment): bool
    {
        $to      = $customer['email'];
        $subject = "✅ Your Booking Confirmed - Tracking: {$shipment['tracking_no']}";
        $body    = $this->buildSenderEmail($customer, $shipment);

        return $this->send($to, $customer['full_name'], $subject, $body);
    }

    /**
     * Send AWB notification to receiver
     */
    public function sendReceiverNotification(array $receiver, array $shipment, array $customer): bool
    {
        // Receiver email might not be in system, use delivery_email if provided
        $to = $shipment['delivery_email'] ?? null;
        if (!$to) {
            return false; // Can't send without receiver email
        }

        $subject = "📦 Incoming Courier - {$shipment['tracking_no']}";
        $body    = $this->buildReceiverEmail($receiver, $shipment, $customer);

        return $this->send($to, $receiver['name'], $subject, $body);
    }

    /**
     * Send AWB receipt as attachment (sender)
     */
    public function sendAWBReceipt(array $customer, array $shipment): bool
    {
        require_once __DIR__ . '/receipt_pdf.php';

        $to      = $customer['email'];
        $subject = "📄 Your AWB Receipt - {$shipment['tracking_no']}";
        $body    = $this->buildReceiptEmail($customer, $shipment);

        // Generate PDF
        $pdf = generateReceiptPDF($shipment);
        $pdfContent = $pdf->Output('S');

        $attachment = [
            'name' => 'Careygo_Receipt_' . $shipment['tracking_no'] . '.pdf',
            'data' => $pdfContent,
            'inline' => [
                'careygo-logo' => __DIR__ . '/../assets/images/Main-Careygo-logo-blue.png',
                'careygo-phone-white' => __DIR__ . '/../assets/images/email-phone-white.png',
                'careygo-envelope-white' => __DIR__ . '/../assets/images/email-envelope-white.png',
                'careygo-phone-blue' => __DIR__ . '/../assets/images/email-phone-blue.png',
                'careygo-envelope-blue' => __DIR__ . '/../assets/images/email-envelope-blue.png',
            ],
        ];

        return $this->send($to, $customer['full_name'], $subject, $body, $attachment);
    }

    /**
     * Send website form notifications to the Careygo team.
     */
    public function sendFormNotification(string $to, string $toName, string $subject, string $htmlBody): bool
    {
        return $this->send($to, $toName, $subject, $htmlBody);
    }

    /**
     * Build sender confirmation email
     */
    private function buildSenderEmail(array $customer, array $shipment): string
    {
        $trackingNo   = htmlspecialchars($shipment['tracking_no']);
        $deliveryName = htmlspecialchars($shipment['delivery_name']);
        $deliveryAddr = htmlspecialchars($shipment['delivery_address']);
        $deliveryCity = htmlspecialchars($shipment['delivery_city']);
        $deliveryPin  = htmlspecialchars($shipment['delivery_pincode']);
        $weight       = number_format($shipment['weight'], 3);
        $price        = number_format($shipment['final_price'], 2);
        $eta          = date('d M Y', strtotime($shipment['estimated_delivery']));
        $serviceLabels = [
            'standard'   => 'Standard Express',
            'premium'    => 'Premium Express',
            'air_cargo'  => 'Air Cargo',
            'surface'    => 'Surface Cargo',
        ];
        $service = $serviceLabels[$shipment['service_type']] ?? ucwords(str_replace('_', ' ', $shipment['service_type']));

        $siteUrl = rtrim(SITE_URL, '/');

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background: #f9fafb; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,26,147,0.1); }
        .header { background: linear-gradient(135deg, #001A93 0%, #3B5BDB 100%); color: #fff; padding: 40px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 28px; }
        .header p { margin: 10px 0 0; font-size: 14px; opacity: 0.9; }
        .logo { height: 40px; margin-bottom: 15px; }
        .content { padding: 30px 20px; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 14px; font-weight: 700; text-transform: uppercase; color: #001A93; margin-bottom: 12px; border-bottom: 2px solid #001A93; padding-bottom: 8px; }
        .detail-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; }
        .detail-label { font-weight: 600; color: #666; }
        .detail-value { color: #333; text-align: right; }
        .highlight { background: #f0f2f9; padding: 15px; border-radius: 8px; border-left: 4px solid #001A93; margin: 15px 0; }
        .tracking-box { font-size: 18px; font-weight: 700; color: #001A93; font-family: 'Courier New', monospace; }
        .button { display: inline-block; background: #001A93; color: #fff; padding: 12px 30px; text-decoration: none; border-radius: 6px; margin-top: 15px; font-weight: 600; }
        .footer { background: #f9fafb; padding: 20px; text-align: center; font-size: 12px; color: #666; border-top: 1px solid #e4e7f0; }
        .footer a { color: #001A93; text-decoration: none; }
        .success-icon { font-size: 48px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="success-icon">✅</div>
            <h1>Booking Confirmed!</h1>
            <p>Your shipment has been successfully registered</p>
        </div>

        <div class="content">
            <div class="highlight">
                <p style="margin: 0; font-size: 12px; color: #666;">Your Tracking Number</p>
                <p class="tracking-box">{$trackingNo}</p>
                <p style="margin: 8px 0 0; font-size: 12px; color: #666;">Keep this for your records</p>
            </div>

            <div class="section">
                <div class="section-title">📦 Shipment Details</div>
                <div class="detail-row">
                    <span class="detail-label">Service Type:</span>
                    <span class="detail-value">{$service}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Weight:</span>
                    <span class="detail-value">{$weight} kg</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Total Amount:</span>
                    <span class="detail-value" style="font-weight: 700; color: #001A93;">₹ {$price}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Estimated Delivery:</span>
                    <span class="detail-value">{$eta}</span>
                </div>
            </div>

            <div class="section">
                <div class="section-title">🎯 Delivery Address</div>
                <p style="margin: 0; font-size: 14px; line-height: 1.6;">
                    <strong>{$deliveryName}</strong><br>
                    {$deliveryAddr}<br>
                    {$deliveryCity}, {$deliveryPin}
                </p>
            </div>

            <div class="section">
                <p style="font-size: 13px; color: #666; margin: 0;">
                    Your shipment is now in our system and will be picked up shortly. You can track your shipment anytime using your tracking number.
                </p>
                <a href="{$siteUrl}/customer/tracking.php?id={$shipment['id']}" class="button">Track Your Shipment →</a>
            </div>
        </div>

        <div class="footer">
            <p style="margin: 0 0 10px;">Need help? <a href="mailto:support@careygo.in">Contact our support team</a></p>
            <p style="margin: 0;">© 2026 Careygo Logistics. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Build receiver notification email
     */
    private function buildReceiverEmail(array $receiver, array $shipment, array $customer): string
    {
        $senderName   = htmlspecialchars($customer['full_name']);
        $trackingNo   = htmlspecialchars($shipment['tracking_no']);
        $pickupCity   = htmlspecialchars($shipment['pickup_city']);
        $deliveryCity = htmlspecialchars($shipment['delivery_city']);
        $weight       = number_format($shipment['weight'], 3);
        $eta          = date('d M Y', strtotime($shipment['estimated_delivery']));
        $description  = htmlspecialchars($shipment['description'] ?? 'Not specified');

        $siteUrl = rtrim(SITE_URL, '/');

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incoming Courier</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background: #f9fafb; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,26,147,0.1); }
        .header { background: linear-gradient(135deg, #001A93 0%, #3B5BDB 100%); color: #fff; padding: 40px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 26px; }
        .header p { margin: 10px 0 0; font-size: 14px; opacity: 0.9; }
        .content { padding: 30px 20px; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 14px; font-weight: 700; text-transform: uppercase; color: #001A93; margin-bottom: 12px; }
        .detail-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; padding-bottom: 8px; border-bottom: 1px solid #f0f0f0; }
        .detail-label { font-weight: 600; color: #666; }
        .detail-value { color: #333; text-align: right; }
        .highlight { background: #fff8e1; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107; margin: 15px 0; }
        .tracking-box { font-size: 16px; font-weight: 700; color: #001A93; font-family: 'Courier New', monospace; }
        .button { display: inline-block; background: #001A93; color: #fff; padding: 12px 30px; text-decoration: none; border-radius: 6px; margin-top: 15px; font-weight: 600; }
        .footer { background: #f9fafb; padding: 20px; text-align: center; font-size: 12px; color: #666; border-top: 1px solid #e4e7f0; }
        .footer a { color: #001A93; text-decoration: none; }
        .package-icon { font-size: 48px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="package-icon">📦</div>
            <h1>Incoming Courier!</h1>
            <p>Shipment notification</p>
        </div>

        <div class="content">
            <div class="section">
                <p style="font-size: 14px; margin: 0;">
                    Hello {$receiver['name']},<br><br>
                    {$senderName} has sent you a shipment via <strong>Careygo Logistics</strong>. Please find the details below:
                </p>
            </div>

            <div class="highlight">
                <p style="margin: 0; font-size: 12px; color: #856404;">Tracking Number</p>
                <p class="tracking-box">{$trackingNo}</p>
                <p style="margin: 8px 0 0; font-size: 12px; color: #856404;">Use this to track your package</p>
            </div>

            <div class="section">
                <div class="section-title">📋 Shipment Information</div>
                <div class="detail-row">
                    <span class="detail-label">Sender:</span>
                    <span class="detail-value">{$senderName}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">From:</span>
                    <span class="detail-value">{$pickupCity}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">To:</span>
                    <span class="detail-value">{$deliveryCity}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Weight:</span>
                    <span class="detail-value">{$weight} kg</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Contents:</span>
                    <span class="detail-value">{$description}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Expected Delivery:</span>
                    <span class="detail-value"><strong>{$eta}</strong></span>
                </div>
            </div>

            <div class="section">
                <p style="font-size: 13px; color: #666; margin: 0;">
                    Your package is on its way! You can track its progress in real-time using the tracking number above.
                </p>
                <a href="{$siteUrl}/public-tracking.php?tracking={$trackingNo}" class="button">Track Package →</a>
            </div>
        </div>

        <div class="footer">
            <p style="margin: 0 0 10px;">Questions? <a href="mailto:support@careygo.in">Contact Careygo Support</a></p>
            <p style="margin: 0;">© 2026 Careygo Logistics. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Build AWB receipt email (detailed invoice/receipt)
     */
    private function buildReceiptEmail(array $customer, array $shipment): string
    {
        $trackingNo      = htmlspecialchars($shipment['tracking_no']);
        $pickupName      = htmlspecialchars($shipment['pickup_name']);
        $pickupPhone     = htmlspecialchars($shipment['pickup_phone']);
        $pickupAddr      = htmlspecialchars($shipment['pickup_address']);
        $pickupCity      = htmlspecialchars($shipment['pickup_city']);
        $pickupState     = htmlspecialchars($shipment['pickup_state']);
        $pickupPin       = htmlspecialchars($shipment['pickup_pincode']);

        $delivName       = htmlspecialchars($shipment['delivery_name']);
        $delivPhone      = htmlspecialchars($shipment['delivery_phone']);
        $delivAddr       = htmlspecialchars($shipment['delivery_address']);
        $delivCity       = htmlspecialchars($shipment['delivery_city']);
        $delivState      = htmlspecialchars($shipment['delivery_state']);
        $delivPin        = htmlspecialchars($shipment['delivery_pincode']);

        $weight          = number_format($shipment['weight'], 3);
        $pieces          = (int)$shipment['pieces'];
        $description     = htmlspecialchars($shipment['description'] ?? '—');
        $declaredValue   = number_format($shipment['declared_value'], 2);
        $basePrice       = number_format($shipment['base_price'], 2);
        $discount        = $shipment['discount_pct'] > 0 ? $shipment['discount_pct'] . '%' : '0%';
        $discountAmt     = number_format($shipment['discount_amount'], 2);
        $finalPrice      = number_format($shipment['final_price'], 2);
        $bookingDate     = date('d M Y H:i', strtotime($shipment['created_at']));
        $eta             = date('d M Y', strtotime($shipment['estimated_delivery']));

        $serviceLabels = [
            'standard'   => 'Standard Express',
            'premium'    => 'Premium Express',
            'air_cargo'  => 'Air Cargo',
            'surface'    => 'Surface Cargo',
        ];
        $service = $serviceLabels[$shipment['service_type']] ?? ucwords(str_replace('_', ' ', $shipment['service_type']));

        $qrCode = urlencode($shipment['tracking_no']);

        return require __DIR__ . '/receipt_email_template.php';


    }

    /**
     * Send email via SMTP (PHPMailer) or PHP mail()
     */
    private function send(string $to, string $toName, string $subject, string $htmlBody, array $attachment = null): bool
    {
        // Validate email
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Try SMTP first if enabled.
        if (env('SMTP_ENABLED', '') === '1') {
            return $this->sendViaSMTP($to, $toName, $subject, $htmlBody, $attachment);
        }

        // Fall back to PHP mail()
        return $this->sendViaPhpMail($to, $toName, $subject, $htmlBody, $attachment);
    }

    /**
     * Send via SMTP (PHPMailer)
     */
    private function sendViaSMTP(string $to, string $toName, string $subject, string $htmlBody, array $attachment = null): bool
    {
        if (!$this->usePhpMailer) {
            return $this->sendViaNativeSMTP($to, $toName, $subject, $htmlBody, $attachment);
        }

        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

            // SMTP configuration
            $mail->isSMTP();
            $mail->Host       = env('SMTP_HOST', 'smtp.gmail.com');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('SMTP_USER', '');
            $mail->Password   = env('SMTP_PASS', '');
            $mail->SMTPSecure = env('SMTP_SECURE', 'tls'); // tls or ssl
            $mail->Port       = (int) env('SMTP_PORT', '587');
            $mail->Timeout    = 30;

            // Email details
            $mail->setFrom($this->from, $this->fromName);
            $mail->addAddress($to, $toName);
            $mail->addReplyTo($this->replyTo);
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = $subject;
            $mail->Body    = $htmlBody;

            if ($attachment) {
                $mail->addStringAttachment($attachment['data'], $attachment['name'], 'base64', 'application/pdf');
                foreach ($attachment['inline'] ?? [] as $cid => $path) {
                    if (is_file($path)) $mail->addEmbeddedImage($path, $cid);
                }
            }

            // Send
            $result = $mail->send();

            // Log attempt
            $this->logEmail($to, $subject, $htmlBody, 'SMTP', true);

            return true;
        } catch (\Exception $e) {
            // Log error
            @error_log('SMTP Email failed to ' . $to . ': ' . $e->getMessage());
            $this->logEmail($to, $subject, $htmlBody, 'SMTP', false, $e->getMessage());

            return false;
        }
    }

    /**
     * Send via SMTP without PHPMailer. Used on hosts where Composer dependencies are not installed.
     */
    private function sendViaNativeSMTP(string $to, string $toName, string $subject, string $htmlBody, array $attachment = null): bool
    {
        $host = $this->smtpEnv('SMTP_HOST', 'smtp.gmail.com');
        $port = (int) $this->smtpEnv('SMTP_PORT', '587');
        $secure = strtolower($this->smtpEnv('SMTP_SECURE', 'tls'));
        $username = $this->smtpEnv('SMTP_USER', '');
        $password = $this->smtpEnv('SMTP_PASS', '');
        $from = filter_var($this->from, FILTER_VALIDATE_EMAIL) ? $this->from : $username;

        if ($host === '' || $username === '' || $password === '' || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
            $this->logEmail($to, $subject, $htmlBody, 'Native-SMTP', false, 'SMTP configuration is incomplete.');
            return false;
        }

        $remote = ($secure === 'ssl' ? 'ssl://' : '') . $host . ':' . $port;
        $socket = @stream_socket_client($remote, $errno, $errstr, 30, STREAM_CLIENT_CONNECT);
        if (!$socket) {
            $this->logEmail($to, $subject, $htmlBody, 'Native-SMTP', false, trim($errstr) ?: 'Could not connect to SMTP server.');
            return false;
        }

        stream_set_timeout($socket, 30);
        $error = '';
        $stage = 'greeting';

        $expect = function (array $codes) use ($socket, &$error, &$stage): bool {
            $response = '';
            while (($line = fgets($socket, 515)) !== false) {
                $response .= $line;
                if (isset($line[3]) && $line[3] === ' ') {
                    break;
                }
            }
            $code = substr($response, 0, 3);
            if (!in_array($code, $codes, true)) {
                $error = 'SMTP ' . $stage . ': ' . (trim($response) ?: 'connection closed or timed out');
                return false;
            }
            return true;
        };

        $sendCommand = function (string $command, array $codes, string $label = 'command') use ($socket, $expect, &$stage): bool {
            $stage = $label;
            @fwrite($socket, $command . "\r\n");
            return $expect($codes);
        };

        $message = $this->buildSmtpMessage($to, $toName, $subject, $htmlBody, $attachment);

        $ok = $expect(['220'])
            && $sendCommand('EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'), ['250'], 'EHLO');

        if ($ok && $secure === 'tls') {
            $ok = $sendCommand('STARTTLS', ['220'], 'STARTTLS')
                && stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)
                && $sendCommand('EHLO ' . ($_SERVER['SERVER_NAME'] ?? 'localhost'), ['250'], 'EHLO after TLS');
        }

        $ok = $ok
            && $sendCommand('AUTH LOGIN', ['334'], 'authentication')
            && $sendCommand(base64_encode($username), ['334'], 'authentication username')
            && $sendCommand(base64_encode($password), ['235'], 'authentication password')
            && $sendCommand('MAIL FROM:<' . $from . '>', ['250'], 'MAIL FROM')
            && $sendCommand('RCPT TO:<' . $to . '>', ['250', '251'], 'RCPT TO')
            && $sendCommand('DATA', ['354'], 'DATA');

        if ($ok) {
            // TLS sockets can accept only part of a large message per write.
            $payload = $this->dotStuff($message) . "\r\n.\r\n";
            $offset = 0;
            $length = strlen($payload);
            while ($offset < $length) {
                $written = @fwrite($socket, substr($payload, $offset, 16384));
                if ($written === false || $written === 0) {
                    $error = 'SMTP connection closed while sending the message.';
                    $ok = false;
                    break;
                }
                $offset += $written;
            }
            if ($ok) {
                $stage = 'message acknowledgement';
                $ok = $expect(['250']);
                if (!$ok && $error === '') {
                    $error = 'No SMTP acknowledgement received after sending the message.';
                }
            }
        }

        if ($ok) $sendCommand('QUIT', ['221'], 'QUIT');
        fclose($socket);

        $this->logEmail($to, $subject, $htmlBody, 'Native-SMTP', $ok, $ok ? '' : $error);
        return $ok;
    }

    private function smtpEnv(string $key, string $default = ''): string
    {
        $value = trim(env($key, $default));
        if (strlen($value) >= 2) {
            $first = $value[0];
            $last = $value[strlen($value) - 1];
            if (($first === "'" && $last === "'") || ($first === '"' && $last === '"')) {
                return substr($value, 1, -1);
            }
        }
        return $value;
    }

    private function buildSmtpMessage(string $to, string $toName, string $subject, string $htmlBody, array $attachment = null): string
    {
        $boundary = '=_Careygo_' . md5((string) microtime(true));
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $headers = [
            'MIME-Version: 1.0',
            'From: ' . $this->fromName . ' <' . $this->from . '>',
            'To: ' . ($toName !== '' ? $toName . ' <' . $to . '>' : $to),
            'Reply-To: ' . $this->replyTo,
            'Subject: ' . $encodedSubject,
            'Date: ' . date('r'),
            'X-Mailer: Careygo/1.0',
        ];

        if ($attachment) {
            $headers[] = 'Content-Type: multipart/mixed; boundary="' . $boundary . '"';
            $related = $boundary . '_related';
            $body = "--{$boundary}\r\n";
            $body .= "Content-Type: multipart/related; boundary=\"{$related}\"\r\n\r\n";
            $body .= "--{$related}\r\n";
            $body .= "Content-Type: text/html; charset=UTF-8\r\n";
            $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $body .= chunk_split(base64_encode($htmlBody)) . "\r\n";
            $body .= $this->inlineImageParts($attachment, $related);
            $body .= "--{$related}--\r\n";
            $body .= "--{$boundary}\r\n";
            $body .= "Content-Type: application/pdf; name=\"{$attachment['name']}\"\r\n";
            $body .= "Content-Disposition: attachment; filename=\"{$attachment['name']}\"\r\n";
            $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $body .= chunk_split(base64_encode($attachment['data'])) . "\r\n";
            $body .= "--{$boundary}--";
        } else {
            $headers[] = 'Content-Type: text/html; charset=UTF-8';
            $headers[] = 'Content-Transfer-Encoding: base64';
            $body = chunk_split(base64_encode($htmlBody));
        }

        return implode("\r\n", $headers) . "\r\n\r\n" . $body;
    }

    private function dotStuff(string $message): string
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", $message);
        $stuffed = preg_replace('/^\./m', '..', $normalized);
        return str_replace("\n", "\r\n", $stuffed);
    }

    /**
     * Send via PHP mail()
     */
    private function sendViaPhpMail(string $to, string $toName, string $subject, string $htmlBody, array $attachment = null): bool
    {
        $boundary = md5(time());
        
        $headers = [
            "MIME-Version: 1.0",
            "From: {$this->fromName} <{$this->from}>",
            "Reply-To: {$this->replyTo}",
            "X-Mailer: Careygo/1.0",
        ];

        if ($attachment) {
            $headers[] = "Content-Type: multipart/mixed; boundary=\"{$boundary}\"";
            $related = $boundary . '_related';
            $message = "--{$boundary}\r\n";
            $message .= "Content-Type: multipart/related; boundary=\"{$related}\"\r\n\r\n";
            $message .= "--{$related}\r\n";
            $message .= "Content-Type: text/html; charset=UTF-8\r\n";
            $message .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $message .= chunk_split(base64_encode($htmlBody)) . "\r\n";
            $message .= $this->inlineImageParts($attachment, $related);
            $message .= "--{$related}--\r\n";
            $message .= "--{$boundary}\r\n";
            $message .= "Content-Type: application/pdf; name=\"{$attachment['name']}\"\r\n";
            $message .= "Content-Disposition: attachment; filename=\"{$attachment['name']}\"\r\n";
            $message .= "Content-Transfer-Encoding: base64\r\n\r\n";
            $message .= chunk_split(base64_encode($attachment['data'])) . "\r\n";
            $message .= "--{$boundary}--";
        } else {
            $headers[] = "Content-Type: text/html; charset=UTF-8";
            $message = $htmlBody;
        }

        $headerStr = implode("\r\n", $headers);

        // Attempt to send via mail()
        $result = @mail($to, $subject, $message, $headerStr);

        // Log attempt
        $this->logEmail($to, $subject, $htmlBody, 'PHP-Mail', $result);

        return $result;
    }

    /**
     * Log email for debugging
     */
    private function inlineImageParts(array $attachment, string $boundary): string
    {
        $parts = '';
        foreach ($attachment['inline'] ?? [] as $cid => $path) {
            if (!is_file($path)) continue;
            $type = strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'png' ? 'image/png' : 'image/jpeg';
            $parts .= "--{$boundary}\r\nContent-Type: {$type}\r\nContent-ID: <{$cid}>\r\nContent-Disposition: inline\r\nContent-Transfer-Encoding: base64\r\n\r\n";
            $parts .= chunk_split(base64_encode(file_get_contents($path))) . "\r\n";
        }
        return $parts;
    }

    private function logEmail(string $to, string $subject, string $body, string $method, bool $success, string $error = ''): void
    {
        $logDir = sys_get_temp_dir() . '/cgo_emails/';
        if (!is_dir($logDir)) @mkdir($logDir, 0700, true);

        $logFile = $logDir . date('Y-m-d_H-i-s') . '_' . md5($to . $subject) . '.txt';
        $logContent = sprintf(
            "Method: %s\nTo: %s\nSubject: %s\nStatus: %s\n%s\n\nBody:\n%s\n\n---\nLogged at: %s\n",
            $method,
            $to,
            $subject,
            $success ? 'SUCCESS' : 'FAILED',
            $error ? 'Error: ' . $error : '',
            substr($body, 0, 500),
            date('Y-m-d H:i:s')
        );

        @file_put_contents($logFile, $logContent, FILE_APPEND);
    }
}
