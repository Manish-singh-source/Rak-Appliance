<?php
// Copy this file to config/mail.php and fill in your SMTP credentials.
// config/mail.php is Git-ignored and must NEVER be committed.
// Test with:  php scripts/test-mail.php you@example.com

return [
    'host'         => 'mail.example.com',
    'port'         => 465,
    'encryption'   => 'ssl',            // 'ssl' for port 465, 'tls' for port 587
    'username'     => 'inquiry@example.com',
    'password'     => 'mailbox-password',
    'timeout'      => 15,

    'from_address' => 'inquiry@example.com',
    'from_name'    => 'RAK Appliances',
    'reply_to'     => 'inquiry@example.com',

    'admin_email'  => 'inquiry@example.com',

    'company_phone'   => '022 2857 6116',
    'company_website' => 'https://rakappliance.com',

    'debug'        => false,
];
