<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

/**
 * Sends all website emails over SMTP (settings in config/mail.php).
 *
 * Form handlers call one method after saving a submission:
 *   (new MailService())->contactSubmitted($id);       // contact, get-in-touch, business enquiry
 *   (new MailService())->registrationSubmitted($id);  // vendor registration
 * Each sends a designed thank-you email to the client and a notification to the admin inbox.
 * Failures never throw: they are written to storage/logs/mail.log so the form keeps working.
 */
class MailService
{
    private array $cfg;
    private MailTemplates $tpl;
    private string $lastError = '';

    public function __construct()
    {
        $this->cfg = require __DIR__ . '/../config/mail.php';
        $this->tpl = new MailTemplates($this->cfg);
    }

    public function lastError(): string
    {
        return $this->lastError;
    }

    // ── Contact / Get in touch / Business enquiry ─────────────

    public function contactSubmitted(int $submissionId): void
    {
        $ct = ContactSubmission::find($submissionId);
        if (!$ct) return;

        $source  = (string)$ct['source'];
        $isB2B   = $source === 'business_enquiry';
        $label   = $this->sourceLabel($source);
        $details = [
            'Name'                              => $ct['name'],
            'Email'                             => $ct['email'],
            'Phone'                             => $ct['phone'] ?? '',
            ($isB2B ? 'Company' : 'Subject')    => $ct['subject'] ?? '',
            'Product of interest'               => $ct['product_interest'] ?? '',
        ];

        // 1. Thank-you to the client
        if (filter_var($ct['email'], FILTER_VALIDATE_EMAIL)) {
            $ok = $this->send(
                $ct['email'], $ct['name'],
                'Thank you for contacting RAK Appliances | Ref: ' . $ct['reference_number'],
                $this->tpl->thankYou($ct['name'], $ct['reference_number'], strtolower($label), $details),
                $this->thankYouText($ct['name'], $ct['reference_number'])
            );
            $this->logNotification('contact_submission', $submissionId, 'customer_thank_you', $ok);
        }

        // 2. Notification to the admin inbox
        $ok = $this->send(
            $this->cfg['admin_email'], $this->cfg['from_name'],
            "New $label: {$ct['name']} | {$ct['reference_number']}",
            $this->tpl->adminNotification("New $label", $ct['reference_number'], $details + ['Source' => $label], (string)$ct['message'], $ct['email']),
            $this->adminText("New $label", $ct['reference_number'], $details, (string)$ct['message']),
            $ct['email'], $ct['name']
        );
        $this->logNotification('contact_submission', $submissionId, 'admin_notification', $ok);
    }

    // ── Vendor registration ───────────────────────────────────

    public function registrationSubmitted(int $registrationId): void
    {
        $reg = Registration::find($registrationId);
        if (!$reg) return;

        $location = trim(implode(', ', array_filter([$reg['city'] ?? '', $reg['state'] ?? ''])));
        $details  = [
            'Name'          => $reg['full_name'],
            'Company'       => $reg['company_name'] ?? '',
            'Email'         => $reg['email'],
            'Mobile'        => $reg['mobile'],
            'Product'       => $reg['product'] ?? '',
            'Purchase type' => $reg['purchase_type'] ?? '',
            'Quantity'      => (string)($reg['quantity'] ?? ''),
            'Location'      => $location,
        ];

        if (filter_var($reg['email'], FILTER_VALIDATE_EMAIL)) {
            $ok = $this->send(
                $reg['email'], $reg['full_name'],
                'Thank you for registering with RAK Appliances | Ref: ' . $reg['reference_number'],
                $this->tpl->thankYou($reg['full_name'], $reg['reference_number'], 'vendor registration', $details),
                $this->thankYouText($reg['full_name'], $reg['reference_number'])
            );
            $this->logNotification('registration', $registrationId, 'customer_thank_you', $ok);
        }

        $adminDetails = $details + ['Address' => $reg['address'] ?? ''];
        $ok = $this->send(
            $this->cfg['admin_email'], $this->cfg['from_name'],
            "New OEM Enquiry: {$reg['full_name']} | {$reg['reference_number']}",
            $this->tpl->adminNotification('New OEM Enquiry', $reg['reference_number'], $adminDetails, (string)($reg['message'] ?? ''), $reg['email']),
            $this->adminText('New OEM Enquiry', $reg['reference_number'], $adminDetails, (string)($reg['message'] ?? '')),
            $reg['email'], $reg['full_name']
        );
        $this->logNotification('registration', $registrationId, 'admin_notification', $ok);
    }

    // ── Admin password reset ──────────────────────────────────

    public function sendPasswordReset(string $email, string $token): bool
    {
        $url = base_url('admin/reset-password.php?token=' . urlencode($token));
        return $this->send(
            $email, '',
            'RAK Appliances Admin | Password Reset',
            $this->tpl->passwordReset($url),
            "Reset your admin password using this link (valid for 1 hour):\n$url\n\nIf you did not request this, ignore this email."
        );
    }

    // ── Test email (used by scripts/test-mail.php) ────────────

    public function sendTest(string $to, bool $verbose = false): bool
    {
        $details = ['Name' => 'Test Customer', 'Email' => $to, 'Phone' => '98765 43210', 'Product of interest' => 'Mixer Grinder'];
        return $this->send(
            $to, 'Test Customer',
            'RAK Appliances | Test email',
            $this->tpl->thankYou('Test Customer', 'RAK-TEST-0001', 'enquiry', $details),
            $this->thankYouText('Test Customer', 'RAK-TEST-0001'),
            null, null, $verbose
        );
    }

    // ── Core send ─────────────────────────────────────────────

    private function send(
        string $toEmail, string $toName, string $subject, string $html, string $text,
        ?string $replyEmail = null, ?string $replyName = null, bool $verbose = false
    ): bool {
        $this->lastError = '';
        $debugLog        = '';
        $mail            = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = $this->cfg['host'];
            $mail->Port       = (int)$this->cfg['port'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $this->cfg['username'];
            $mail->Password   = $this->cfg['password'];
            $mail->SMTPSecure = strtolower((string)$this->cfg['encryption']) === 'ssl'
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Timeout    = (int)($this->cfg['timeout'] ?? 15);
            $mail->CharSet    = PHPMailer::CHARSET_UTF8;
            $mail->Encoding   = PHPMailer::ENCODING_BASE64;
            $mail->XMailer    = ' ';

            if ($verbose || !empty($this->cfg['debug'])) {
                $mail->SMTPDebug   = SMTP::DEBUG_SERVER;
                $mail->Debugoutput = function (string $line) use (&$debugLog, $verbose): void {
                    $debugLog .= $line;
                    if ($verbose) echo $line;
                };
            }

            $mail->setFrom($this->cfg['from_address'], $this->cfg['from_name']);
            $mail->Sender = $this->cfg['from_address'];
            $mail->addAddress($toEmail, $toName);
            if ($replyEmail && filter_var($replyEmail, FILTER_VALIDATE_EMAIL)) {
                $mail->addReplyTo($replyEmail, (string)$replyName);
            } else {
                $mail->addReplyTo($this->cfg['reply_to'] ?: $this->cfg['from_address'], $this->cfg['from_name']);
            }

            $logo = __DIR__ . '/../assets/myimage/email-logo.png';
            if (is_file($logo)) {
                $mail->addEmbeddedImage($logo, MailTemplates::LOGO_CID, 'rak-logo.png', PHPMailer::ENCODING_BASE64, 'image/png');
            }

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $html;
            $mail->AltBody = $text;

            $mail->send();
            $this->writeLog("SENT to $toEmail | $subject");
            if ($debugLog !== '') $this->writeLog("SMTP debug:\n" . $debugLog);
            return true;
        } catch (\Throwable $e) {
            $this->lastError = $mail->ErrorInfo ?: $e->getMessage();
            $this->writeLog("FAILED to $toEmail | $subject | {$this->lastError}" . ($debugLog !== '' ? "\nSMTP debug:\n$debugLog" : ''));
            return false;
        }
    }

    // ── Plain-text versions ───────────────────────────────────

    private function thankYouText(string $name, string $reference): string
    {
        return "Dear $name,\n\n"
            . "Thank you for contacting RAK Appliances. We have received your request and our team\n"
            . "will get back to you within 24-48 business hours.\n\n"
            . "Your reference number: $reference\n\n"
            . "Have something to add? Simply reply to this email.\n\n"
            . "Warm regards,\nTeam RAK Appliances\n"
            . ($this->cfg['company_phone'] ?? '') . ' | ' . ($this->cfg['reply_to'] ?: $this->cfg['from_address']);
    }

    private function adminText(string $title, string $reference, array $details, string $message): string
    {
        $out = "$title\nReference: $reference\nDate: " . date('d M Y, h:i A') . "\n\n";
        foreach ($details as $k => $v) {
            if (trim((string)$v) !== '') $out .= "$k: $v\n";
        }
        return $out . "\nMessage:\n" . ($message !== '' ? $message : '-');
    }

    // ── Logging ───────────────────────────────────────────────

    private function writeLog(string $line): void
    {
        $dir = __DIR__ . '/../storage/logs';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        @file_put_contents($dir . '/mail.log', '[' . date('Y-m-d H:i:s') . '] ' . $line . PHP_EOL, FILE_APPEND | LOCK_EX);
        if (str_starts_with($line, 'FAILED')) error_log('MailService: ' . $line);
    }

    private function logNotification(string $type, int $id, string $notifType, bool $ok): void
    {
        try {
            Database::getInstance()->prepare(
                'INSERT INTO notification_logs (submission_type, submission_id, notification_type, delivery_status, sent_at)
                 VALUES (?,?,?,?,NOW())'
            )->execute([$type, $id, $notifType, $ok ? 'sent' : 'failed']);
        } catch (\Throwable) {
            // Non-fatal
        }
    }

    private function sourceLabel(string $source): string
    {
        return match ($source) {
            'business_enquiry' => 'Business Enquiry',
            'get_in_touch'     => 'Get in Touch Request',
            'contact_form'     => 'Contact Enquiry',
            default            => ucwords(str_replace('_', ' ', $source)),
        };
    }
}
