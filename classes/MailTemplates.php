<?php
declare(strict_types=1);

/**
 * HTML email templates for RAK Appliances.
 * Table-based markup with inline styles so it renders in Gmail, Outlook and mobile clients.
 */
class MailTemplates
{
    public const LOGO_CID = 'rak-logo';

    private const BRAND      = '#127a72';
    private const BRAND_DARK = '#0b4540';
    private const INK        = '#1d2b2a';
    private const MUTED      = '#5f6b6a';
    private const SOFT_BG    = '#f2f7f6';
    private const LINE       = '#e3ecea';

    public function __construct(private array $cfg) {}

    // ── Thank-you email to the client ─────────────────────────

    /**
     * @param array<string,string> $details label => value summary of what the client submitted
     */
    public function thankYou(string $name, string $reference, string $formLabel, array $details): string
    {
        $n   = $this->e($name);
        $ref = $this->e($reference);
        $fl  = $this->e($formLabel);

        $body = '
        <tr><td align="center" style="padding:40px 40px 8px">
          <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
            <td align="center" width="64" height="64" style="width:64px;height:64px;border-radius:32px;background:' . self::SOFT_BG . ';color:' . self::BRAND . ';font-size:32px;font-weight:700;line-height:64px;text-align:center">&#10003;</td>
          </tr></table>
        </td></tr>
        <tr><td align="center" style="padding:16px 40px 0">
          <h1 style="margin:0;font-size:26px;line-height:34px;color:' . self::INK . ';font-weight:700">Thank you, ' . $n . '!</h1>
        </td></tr>
        <tr><td align="center" style="padding:12px 48px 0;font-size:15px;line-height:24px;color:' . self::MUTED . '">
          We have received your <strong style="color:' . self::INK . '">' . $fl . '</strong> and our team is already looking into it.
          You can expect to hear from us within <strong style="color:' . self::INK . '">24&ndash;48 business hours</strong>.
        </td></tr>

        <tr><td align="center" style="padding:28px 40px 8px">
          <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border:1px dashed ' . self::BRAND . ';border-radius:10px;background:' . self::SOFT_BG . '">
            <tr><td align="center" style="padding:14px 32px">
              <div style="font-size:11px;letter-spacing:1.5px;text-transform:uppercase;color:' . self::MUTED . '">Your reference number</div>
              <div style="font-size:22px;font-weight:700;letter-spacing:1px;color:' . self::BRAND_DARK . ';padding-top:4px">' . $ref . '</div>
            </td></tr>
          </table>
          <div style="font-size:12px;color:' . self::MUTED . ';padding-top:8px">Please quote this number in any further communication.</div>
        </td></tr>'

        . $this->detailsBlock('Summary of your submission', $details) . '

        <tr><td style="padding:28px 40px 0">
          <h2 style="margin:0 0 14px;font-size:16px;color:' . self::INK . '">What happens next?</h2>
          ' . $this->step('1', 'Review', 'Our team reviews your requirement in detail.')
            . $this->step('2', 'Get in touch', 'A RAK Appliances representative contacts you by phone or email.')
            . $this->step('3', 'Solution', 'We share product details, pricing and the next steps with you.') . '
        </td></tr>

        <tr><td align="center" style="padding:30px 40px 40px">
          <p style="margin:0 0 18px;font-size:14px;line-height:22px;color:' . self::MUTED . '">Have something to add? Simply reply to this email.</p>
          <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
            <td align="center" bgcolor="' . self::BRAND . '" style="border-radius:8px">
              <a href="' . $this->e($this->cfg['company_website'] ?? '#') . '" target="_blank" style="display:inline-block;padding:13px 30px;font-size:15px;font-weight:600;color:#ffffff;text-decoration:none;border-radius:8px">Explore Our Products</a>
            </td>
          </tr></table>
          <p style="margin:28px 0 0;font-size:14px;line-height:22px;color:' . self::INK . '">Warm regards,<br><strong>Team RAK Appliances</strong></p>
        </td></tr>';

        return $this->layout("Thank you for contacting RAK Appliances - Ref $reference", $body);
    }

    // ── Admin notification ────────────────────────────────────

    /**
     * @param array<string,string> $details label => value
     */
    public function adminNotification(string $title, string $reference, array $details, string $message, string $replyEmail): string
    {
        $msgHtml = $message !== '' ? nl2br($this->e($message)) : '&mdash;';
        $mail    = $this->e($replyEmail);

        $body = '
        <tr><td style="padding:36px 40px 0">
          <div style="font-size:11px;letter-spacing:1.5px;text-transform:uppercase;color:' . self::BRAND . ';font-weight:700">New website submission</div>
          <h1 style="margin:6px 0 0;font-size:22px;line-height:30px;color:' . self::INK . '">' . $this->e($title) . '</h1>
          <p style="margin:8px 0 0;font-size:14px;color:' . self::MUTED . '">Reference <strong style="color:' . self::INK . '">' . $this->e($reference) . '</strong> &bull; ' . date('d M Y, h:i A') . '</p>
        </td></tr>'
        . $this->detailsBlock('Details', $details) . '
        <tr><td style="padding:22px 40px 0">
          <h2 style="margin:0 0 10px;font-size:15px;color:' . self::INK . '">Message</h2>
          <div style="background:' . self::SOFT_BG . ';border-left:4px solid ' . self::BRAND . ';border-radius:6px;padding:16px 18px;font-size:14px;line-height:22px;color:' . self::INK . '">' . $msgHtml . '</div>
        </td></tr>
        <tr><td style="padding:28px 40px 40px">
          <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
            <td bgcolor="' . self::BRAND . '" style="border-radius:8px">
              <a href="mailto:' . $mail . '" style="display:inline-block;padding:12px 26px;font-size:14px;font-weight:600;color:#ffffff;text-decoration:none">Reply to customer</a>
            </td>
          </tr></table>
        </td></tr>';

        return $this->layout($title . ' - ' . $reference, $body);
    }

    // ── Admin password reset ──────────────────────────────────

    public function passwordReset(string $resetUrl): string
    {
        $url  = $this->e($resetUrl);
        $body = '
        <tr><td style="padding:40px 40px 0">
          <h1 style="margin:0;font-size:22px;color:' . self::INK . '">Reset your admin password</h1>
          <p style="margin:14px 0 0;font-size:15px;line-height:24px;color:' . self::MUTED . '">We received a request to reset the password for your RAK Appliances admin account. This link expires in <strong>1 hour</strong>.</p>
        </td></tr>
        <tr><td align="center" style="padding:28px 40px">
          <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
            <td bgcolor="' . self::BRAND . '" style="border-radius:8px">
              <a href="' . $url . '" style="display:inline-block;padding:13px 30px;font-size:15px;font-weight:600;color:#ffffff;text-decoration:none">Reset Password</a>
            </td>
          </tr></table>
        </td></tr>
        <tr><td style="padding:0 40px 40px;font-size:12px;line-height:20px;color:' . self::MUTED . '">
          Or paste this link into your browser:<br><a href="' . $url . '" style="color:' . self::BRAND . ';word-break:break-all">' . $url . '</a><br><br>
          If you did not request this, you can safely ignore this email.
        </td></tr>';

        return $this->layout('Reset your admin password', $body);
    }

    // ── Building blocks ───────────────────────────────────────

    private function detailsBlock(string $heading, array $details): string
    {
        $rows = '';
        $i    = 0;
        foreach ($details as $label => $value) {
            $value = trim((string)$value);
            if ($value === '') continue;
            $bg    = $i++ % 2 === 0 ? '#ffffff' : '#fafcfc';
            $rows .= '<tr>
              <td width="38%" style="padding:11px 16px;background:' . $bg . ';border-bottom:1px solid ' . self::LINE . ';font-size:13px;color:' . self::MUTED . ';vertical-align:top">' . $this->e($label) . '</td>
              <td style="padding:11px 16px;background:' . $bg . ';border-bottom:1px solid ' . self::LINE . ';font-size:14px;color:' . self::INK . ';font-weight:600">' . nl2br($this->e($value)) . '</td>
            </tr>';
        }
        if ($rows === '') return '';

        return '
        <tr><td style="padding:28px 40px 0">
          <h2 style="margin:0 0 12px;font-size:16px;color:' . self::INK . '">' . $this->e($heading) . '</h2>
          <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border:1px solid ' . self::LINE . ';border-radius:8px;border-collapse:separate;overflow:hidden">' . $rows . '</table>
        </td></tr>';
    }

    private function step(string $num, string $title, string $text): string
    {
        return '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:12px"><tr>
          <td width="40" valign="top">
            <div style="width:28px;height:28px;border-radius:14px;background:' . self::BRAND . ';color:#ffffff;font-size:13px;font-weight:700;line-height:28px;text-align:center">' . $num . '</div>
          </td>
          <td valign="top" style="font-size:14px;line-height:21px;color:' . self::MUTED . '"><strong style="color:' . self::INK . '">' . $this->e($title) . '</strong><br>' . $this->e($text) . '</td>
        </tr></table>';
    }

    private function layout(string $preheader, string $rows): string
    {
        $phone   = $this->e($this->cfg['company_phone'] ?? '');
        $tel     = preg_replace('/\D+/', '', $this->cfg['company_phone'] ?? '');
        $email   = $this->e($this->cfg['reply_to'] ?: $this->cfg['from_address']);
        $site    = $this->e($this->cfg['company_website'] ?? '');
        $siteTxt = $this->e(preg_replace('#^https?://#', '', $this->cfg['company_website'] ?? ''));

        return '<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<title>' . $this->e($preheader) . '</title>
<style>
  @media only screen and (max-width:620px){
    .container{width:100%!important;border-radius:0!important}
    td[style*="padding:36px 40px"],td[style*="padding:40px 40px"],td[style*="padding:28px 40px"],td[style*="padding:22px 40px"],td[style*="padding:30px 40px"]{padding-left:22px!important;padding-right:22px!important}
  }
</style>
</head>
<body style="margin:0;padding:0;background:#e9f0ef;font-family:\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif;-webkit-font-smoothing:antialiased">
<div style="display:none;max-height:0;overflow:hidden;opacity:0">' . $this->e($preheader) . '</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#e9f0ef">
<tr><td align="center" style="padding:28px 12px">
  <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden">
    <tr><td align="center" bgcolor="' . self::BRAND_DARK . '" style="background:' . self::BRAND_DARK . ';background-image:linear-gradient(135deg,' . self::BRAND_DARK . ' 0%,' . self::BRAND . ' 100%);padding:26px 40px">
      <img src="cid:' . self::LOGO_CID . '" width="120" alt="RAK Appliances" style="display:block;width:120px;height:auto;border:0;color:#ffffff;font-size:22px;font-weight:700">
    </td></tr>
    ' . $rows . '
    <tr><td bgcolor="' . self::BRAND_DARK . '" style="background:' . self::BRAND_DARK . ';padding:26px 40px;text-align:center">
      <div style="font-size:15px;font-weight:700;color:#ffffff">RAK Appliances Pvt. Ltd.</div>
      <div style="font-size:13px;line-height:22px;color:#b9d6d2;padding-top:8px">
        ' . ($phone !== '' ? '<a href="tel:' . $tel . '" style="color:#ffffff;text-decoration:none">' . $phone . '</a> &nbsp;|&nbsp; ' : '') . '
        <a href="mailto:' . $email . '" style="color:#ffffff;text-decoration:none">' . $email . '</a>'
        . ($site !== '' ? '<br><a href="' . $site . '" style="color:#ffffff;text-decoration:none">' . $siteTxt . '</a>' : '') . '
      </div>
      <div style="font-size:11px;color:#86aaa5;padding-top:14px">&copy; ' . date('Y') . ' RAK Appliances. All rights reserved.<br>You received this email because you submitted a form on our website.</div>
    </td></tr>
  </table>
</td></tr>
</table>
</body></html>';
    }

    private function e(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }
}
