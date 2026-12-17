<?php
declare(strict_types=1);
require_once __DIR__ . '/../../admin/includes/auth-check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(base_url('admin/contacts/index.php'));
csrf_enforce();

$id   = (int)($_POST['submission_id'] ?? 0);
$note = trim($_POST['note'] ?? '');

if (!$id) { flash_set('error', 'Invalid message.'); redirect(base_url('admin/contacts/index.php')); }
if ($note === '' || mb_strlen($note) > 2000) {
    flash_set('error', 'Note must be 1–2000 characters.');
    redirect(base_url('admin/contacts/view.php?id=' . $id));
}

$ct = ContactSubmission::find($id);
if (!$ct) { flash_set('error', 'Message not found.'); redirect(base_url('admin/contacts/index.php')); }

try {
    ContactSubmission::addNote($id, (int)$_SESSION['admin_id'], $note);
    flash_set('success', 'Note added.');
} catch (\Throwable $e) {
    flash_set('error', 'Failed to save note. Please try again.');
}

redirect(base_url('admin/contacts/view.php?id=' . $id));
