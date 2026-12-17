<?php
declare(strict_types=1);
require_once __DIR__ . '/../../admin/includes/auth-check.php';

$ids = isset($_GET['ids']) ? [(int)$_GET['ids']] : [];

$filters = [
    'search'    => trim($_GET['search'] ?? ''),
    'status'    => $_GET['status'] ?? '',
    'sources'   => ['contact_form', 'get_in_touch'],
    'source'    => $_GET['source'] ?? '',
    'date_from' => $_GET['date_from'] ?? '',
    'date_to'   => $_GET['date_to'] ?? '',
    'sort'      => $_GET['sort'] ?? 'created_at',
    'dir'       => $_GET['dir'] ?? 'desc',
    'ids'       => $ids,
];
if ($filters['source']) unset($filters['sources']);

$filename = 'contact_messages_' . date('Ymd_His') . '.csv';
csv_send_headers($filename);
ContactSubmission::exportCsv($filters);
exit;
