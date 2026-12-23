<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/init.php';

// The Business Enquiry form has been removed. Send old links to Get in Touch.
header('Location: ' . base_url('contact.php?source=get_in_touch'), true, 301);
exit;
