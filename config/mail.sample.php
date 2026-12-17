<?php
// Copy this file to config/mail.php and fill in your SMTP credentials.
// config/mail.php is Git-ignored and must NEVER be committed.

return [
    'host'       => 'smtp.example.com',
    'port'       => 587,
    'username'   => 'your-smtp-username',
    'password'   => 'your-smtp-password',
    'encryption' => 'tls',              // 'tls' (STARTTLS on 587) or 'ssl' (465)
    'from_email' => 'info@rakappliances.com',
    'from_name'  => 'RAK Appliances',
    'admin_notify_email' => 'info@rakappliances.com',

    // Local development: set to true and configure Mailpit/Mailtrap
    'dev_mode'   => true,
    // When dev_mode is true, all emails go to this address instead
    'dev_email'  => 'dev@localhost',
];
