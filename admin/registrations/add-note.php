<?php
declare(strict_types=1);
require_once __DIR__ . '/../../admin/includes/auth-check.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin/registrations/index.php'));
}

csrf_enforce();

$id   = (int)($_POST['registration_id'] ?? 0);
$note = trim($_POST['note'] ?? '');

if (!$id) {
    flash_set('error', 'Invalid registration.');
    redirect(base_url('admin/registrations/index.php'));
}

if ($note === '' || mb_strlen($note) > 2000) {
    flash_set('error', 'Note must be between 1 and 2000 characters.');
    redirect(base_url('admin/registrations/view.php?id=' . $id));
}

$reg = Registration::find($id);
if (!$reg) {
    flash_set('error', 'Registration not found.');
    redirect(base_url('admin/registrations/index.php'));
}

try {
    $adminId = (int)$_SESSION['admin_id'];
    Registration::addNote($id, $adminId, $note);
    flash_set('success', 'Note added.');
} catch (Throwable $e) {
    flash_set('error', 'Failed to save note. Please try again.');
}

redirect(base_url('admin/registrations/view.php?id=' . $id));
