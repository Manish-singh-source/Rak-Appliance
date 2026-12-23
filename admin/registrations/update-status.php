<?php
declare(strict_types=1);
require_once __DIR__ . '/../../admin/includes/auth-check.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url('admin/registrations/index.php'));
}

csrf_enforce();

$id     = (int)($_POST['registration_id'] ?? 0);
$action = $_POST['action'] ?? 'status';

if (!$id) {
    flash_set('error', 'Invalid registration.');
    redirect(base_url('admin/registrations/index.php'));
}

$reg = Registration::find($id);
if (!$reg) {
    flash_set('error', 'Registration not found.');
    redirect(base_url('admin/registrations/index.php'));
}

try {
    if ($action === 'delete') {
        Registration::softDelete($id);
        flash_set('success', 'OEM enquiry deleted. You can restore it from Deleted.');
        redirect(base_url('admin/registrations/index.php'));
    } elseif ($action === 'restore') {
        Registration::restore($id);
        flash_set('success', 'OEM enquiry restored.');
        if (($_POST['return'] ?? '') === 'deleted') {
            redirect(base_url('admin/registrations/index.php?deleted=1'));
        }
    } elseif ($action === 'archive') {
        Registration::archive($id);
        flash_set('success', 'Enquiry archived.');
    } elseif ($action === 'unarchive') {
        Registration::unarchive($id);
        flash_set('success', 'Enquiry unarchived.');
    } else {
        $status = $_POST['status'] ?? '';
        Registration::updateStatus($id, $status);
        flash_set('success', 'Status updated to ' . ucfirst(str_replace('_', ' ', $status)) . '.');
    }
} catch (InvalidArgumentException $e) {
    flash_set('error', e($e->getMessage()));
} catch (Throwable $e) {
    flash_set('error', 'An error occurred. Please try again.');
}

redirect(base_url('admin/registrations/view.php?id=' . $id));
