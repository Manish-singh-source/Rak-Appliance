<?php
// Sends a sample thank-you email using config/mail.php and prints the SMTP conversation.
// Usage (from the project folder):  php scripts/test-mail.php you@example.com
// Preview the design without sending:  php scripts/test-mail.php --preview > preview.html

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../includes/functions.php';
spl_autoload_register(static function (string $c): void {
    $f = __DIR__ . '/../classes/' . $c . '.php';
    if (is_file($f)) require_once $f;
});
date_default_timezone_set('Asia/Kolkata');

$arg = $argv[1] ?? '';

if ($arg === '--preview') {
    $cfg  = require __DIR__ . '/../config/mail.php';
    $html = (new MailTemplates($cfg))->thankYou('Test Customer', 'RAK-TEST-0001', 'business enquiry', [
        'Name' => 'Test Customer', 'Email' => 'customer@example.com', 'Phone' => '98765 43210',
        'Company' => 'Example Traders', 'Product of interest' => 'Mixer Grinder',
    ]);
    // Show the logo in a browser preview (email clients use the embedded cid: image)
    echo str_replace('cid:' . MailTemplates::LOGO_CID, '../assets/myimage/email-logo.png', $html);
    exit(0);
}

if (!filter_var($arg, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage: php scripts/test-mail.php you@example.com\n");
    exit(1);
}

$svc = new MailService();
echo "Sending test email to $arg ...\n\n";
if ($svc->sendTest($arg, true)) {
    echo "\nSUCCESS: email sent. Check the inbox (and spam folder) of $arg\n";
    exit(0);
}
echo "\nFAILED: " . $svc->lastError() . "\n";
echo "Check host / port / encryption / password in config/mail.php\n";
exit(1);
