<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

class MailService
{
    private PHPMailer $mailer;
    private array $cfg;

    public function __construct()
    {
        $this->cfg    = require __DIR__ . '/../config/mail.php';
        $this->mailer = $this->buildMailer();
    }

    private function buildMailer(): PHPMailer
    {
        $mail = new PHPMailer(true);
        $cfg  = $this->cfg;

        $mail->isSMTP();
        $mail->Host        = $cfg['host'];
        $mail->SMTPAuth    = true;
        $mail->Username    = $cfg['username'];
        $mail->Password    = $cfg['password'];
        $mail->SMTPSecure  = $cfg['encryption'] === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port        = (int)$cfg['port'];
        $mail->CharSet     = 'UTF-8';
        $mail->Timeout     = 10;

        $mail->setFrom($cfg['from_address'], $cfg['from_name']);
        $mail->addReplyTo($cfg['reply_to'] ?: $cfg['from_address'], $cfg['from_name']);

        return $mail;
    }

    // ── Notify admin of new registration ─────────────────────

    public function notifyNewRegistration(int $registrationId): void
    {
        $reg = Registration::find($registrationId);
        if (!$reg) return;

        $to      = $this->cfg['admin_email'];
        $subject = 'New Vendor Registration: ' . $reg['full_name'] . ' — ' . $reg['reference_number'];
        $html    = $this->registrationEmailHtml($reg);
        $text    = $this->registrationEmailText($reg);

        $this->send($to, $this->cfg['from_name'], $subject, $html, $text);

        // Log notification
        $this->logNotification('registration', $registrationId, 'admin_notification', 'sent');
    }

    // ── Notify admin of new contact submission ────────────────

    public function notifyNewContact(int $submissionId): void
    {
        $ct = ContactSubmission::find($submissionId);
        if (!$ct) return;

        $to      = $this->cfg['admin_email'];
        $subject = 'New Enquiry (' . $this->sourceLabel($ct['source']) . '): ' . $ct['name'] . ' — ' . $ct['reference_number'];
        $html    = $this->contactEmailHtml($ct);
        $text    = $this->contactEmailText($ct);

        $this->send($to, $this->cfg['from_name'], $subject, $html, $text);

        $this->logNotification('contact_submission', $submissionId, 'admin_notification', 'sent');
    }

    // ── Password reset email ──────────────────────────────────

    public function sendPasswordReset(string $email, string $name, string $resetUrl): void
    {
        $subject = 'RAK Appliances Admin — Password Reset';
        $html    = $this->passwordResetHtml($name, $resetUrl);
        $text    = "Hi $name,\n\nClick this link to reset your password:\n$resetUrl\n\nThis link expires in 1 hour.\n\nIf you did not request a reset, ignore this email.";

        $this->send($email, $name, $subject, $html, $text);
    }

    // ── Core send ─────────────────────────────────────────────

    private function send(string $toEmail, string $toName, string $subject, string $html, string $text): void
    {
        $mail = $this->mailer;
        $mail->clearAddresses();
        $mail->addAddress($toEmail, $toName);
        $mail->Subject = $subject;
        $mail->isHTML(true);
        $mail->Body    = $html;
        $mail->AltBody = $text;
        $mail->send();
    }

    // ── Notification log ──────────────────────────────────────

    private function logNotification(string $type, int $id, string $notifType, string $status): void
    {
        try {
            Database::getInstance()->prepare(
                'INSERT INTO notification_logs (submission_type, submission_id, notification_type, delivery_status, sent_at)
                 VALUES (?,?,?,?,NOW())'
            )->execute([$type, $id, $notifType, $status]);
        } catch (\Throwable) {
            // Non-fatal
        }
    }

    // ── Email templates ───────────────────────────────────────

    private function registrationEmailHtml(array $reg): string
    {
        $ref  = htmlspecialchars($reg['reference_number'], ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars($reg['full_name'], ENT_QUOTES, 'UTF-8');
        $co   = htmlspecialchars($reg['company_name'] ?: '—', ENT_QUOTES, 'UTF-8');
        $em   = htmlspecialchars($reg['email'], ENT_QUOTES, 'UTF-8');
        $mob  = htmlspecialchars($reg['mobile'], ENT_QUOTES, 'UTF-8');
        $prod = htmlspecialchars($reg['product'], ENT_QUOTES, 'UTF-8');
        $type = htmlspecialchars($reg['purchase_type'], ENT_QUOTES, 'UTF-8');
        $st   = htmlspecialchars($reg['state'] ?: '—', ENT_QUOTES, 'UTF-8');
        $city = htmlspecialchars($reg['city'] ?: '—', ENT_QUOTES, 'UTF-8');
        $qty  = htmlspecialchars((string)$reg['quantity'], ENT_QUOTES, 'UTF-8');
        $msg  = htmlspecialchars($reg['message'] ?: '—', ENT_QUOTES, 'UTF-8');
        $date = date('d M Y, H:i', strtotime($reg['created_at']));

        return $this->emailWrap("New Vendor Registration — $ref", "
            <h2 style='color:#087f7b;margin:0 0 16px'>New Vendor Registration Received</h2>
            <p style='color:#555;margin:0 0 20px'>Reference: <strong>$ref</strong> — $date</p>
            <table style='width:100%;border-collapse:collapse;font-size:14px'>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666;width:140px'>Name</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$name</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666'>Company</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$co</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666'>Email</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$em</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666'>Mobile</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$mob</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666'>Product</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$prod</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666'>Type</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$type</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666'>Quantity</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$qty</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666'>State/City</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$st / $city</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666;vertical-align:top'>Message</td><td style='padding:8px 12px'>$msg</td></tr>
            </table>");
    }

    private function registrationEmailText(array $reg): string
    {
        return "New Vendor Registration: {$reg['reference_number']}\n\n"
            . "Name: {$reg['full_name']}\nCompany: {$reg['company_name']}\n"
            . "Email: {$reg['email']}\nMobile: {$reg['mobile']}\n"
            . "Product: {$reg['product']}\nType: {$reg['purchase_type']}\n"
            . "Qty: {$reg['quantity']}\nState: {$reg['state']} / {$reg['city']}\n"
            . "Message: {$reg['message']}\n"
            . "Date: " . date('d M Y H:i', strtotime($reg['created_at']));
    }

    private function contactEmailHtml(array $ct): string
    {
        $ref  = htmlspecialchars($ct['reference_number'], ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars($ct['name'], ENT_QUOTES, 'UTF-8');
        $em   = htmlspecialchars($ct['email'], ENT_QUOTES, 'UTF-8');
        $ph   = htmlspecialchars($ct['phone'] ?: '—', ENT_QUOTES, 'UTF-8');
        $src  = htmlspecialchars($this->sourceLabel($ct['source']), ENT_QUOTES, 'UTF-8');
        $pi   = htmlspecialchars($ct['product_interest'] ?: '—', ENT_QUOTES, 'UTF-8');
        $sub  = htmlspecialchars($ct['subject'] ?: '—', ENT_QUOTES, 'UTF-8');
        $msg  = nl2br(htmlspecialchars($ct['message'], ENT_QUOTES, 'UTF-8'));
        $date = date('d M Y, H:i', strtotime($ct['created_at']));

        return $this->emailWrap("New Enquiry — $ref", "
            <h2 style='color:#087f7b;margin:0 0 16px'>New Enquiry Received</h2>
            <p style='color:#555;margin:0 0 20px'>Reference: <strong>$ref</strong> — $date</p>
            <table style='width:100%;border-collapse:collapse;font-size:14px'>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666;width:140px'>Name</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$name</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666'>Source</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$src</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666'>Email</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$em</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666'>Phone</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$ph</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666'>Product</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$pi</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666'>Subject</td><td style='padding:8px 12px;border-bottom:1px solid #e8f0ee'>$sub</td></tr>
              <tr><td style='padding:8px 12px;background:#f5faf9;color:#666;vertical-align:top'>Message</td><td style='padding:8px 12px'>$msg</td></tr>
            </table>");
    }

    private function contactEmailText(array $ct): string
    {
        return "New Enquiry: {$ct['reference_number']}\n\n"
            . "Name: {$ct['name']}\nEmail: {$ct['email']}\nPhone: {$ct['phone']}\n"
            . "Source: {$this->sourceLabel($ct['source'])}\nProduct: {$ct['product_interest']}\n"
            . "Subject: {$ct['subject']}\n\nMessage:\n{$ct['message']}\n"
            . "Date: " . date('d M Y H:i', strtotime($ct['created_at']));
    }

    private function passwordResetHtml(string $name, string $resetUrl): string
    {
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $safeUrl  = htmlspecialchars($resetUrl, ENT_QUOTES, 'UTF-8');

        return $this->emailWrap('Password Reset Request', "
            <h2 style='color:#087f7b;margin:0 0 16px'>Password Reset Request</h2>
            <p style='color:#555;margin:0 0 16px'>Hi $safeName,</p>
            <p style='color:#555;margin:0 0 20px'>Click the button below to reset your password. This link expires in <strong>1 hour</strong>.</p>
            <p style='text-align:center;margin:28px 0'>
              <a href='$safeUrl' style='display:inline-block;padding:14px 28px;background:#087f7b;color:#fff;border-radius:8px;text-decoration:none;font-weight:600;font-size:15px'>Reset Password</a>
            </p>
            <p style='color:#888;font-size:13px'>Or paste this link: <a href='$safeUrl' style='color:#087f7b'>$safeUrl</a></p>
            <p style='color:#aaa;font-size:12px;margin-top:24px'>If you did not request a password reset, you can safely ignore this email.</p>");
    }

    private function emailWrap(string $previewText, string $body): string
    {
        return '<!DOCTYPE html>
<html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>' . htmlspecialchars($previewText, ENT_QUOTES, 'UTF-8') . '</title></head>
<body style="margin:0;padding:0;background:#f0f4f4;font-family:Arial,sans-serif">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f4f4;padding:30px 0">
<tr><td align="center">
<table width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.08)">
  <tr><td style="background:#087f7b;padding:24px 32px">
    <span style="color:#fff;font-size:20px;font-weight:700;letter-spacing:-0.5px">RAK Appliances</span>
  </td></tr>
  <tr><td style="padding:32px">' . $body . '</td></tr>
  <tr><td style="background:#f5faf9;padding:16px 32px;text-align:center;color:#aaa;font-size:12px">
    &copy; ' . date('Y') . ' RAK Appliances Pvt. Ltd. &bull; Mumbai, Maharashtra
  </td></tr>
</table>
</td></tr>
</table>
</body></html>';
    }

    private function sourceLabel(string $source): string
    {
        return match($source) {
            'business_enquiry' => 'Business Enquiry',
            'get_in_touch'     => 'Get in Touch',
            'contact_form'     => "Let's Talk",
            default            => ucfirst($source),
        };
    }
}
