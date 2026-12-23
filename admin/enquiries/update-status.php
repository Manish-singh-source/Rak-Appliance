<?php
declare(strict_types=1);
require_once __DIR__ . '/../../admin/includes/auth-check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(base_url('admin/enquiries/index.php'));
csrf_enforce();

$id     = (int)($_POST['submission_id'] ?? 0);
$action = $_POST['action'] ?? 'status';

if (!$id) { flash_set('error', 'Invalid enquiry.'); redirect(base_url('admin/enquiries/index.php')); }

$enq = ContactSubmission::find($id);
if (!$enq) { flash_set('error', 'Enquiry not found.'); redirect(base_url('admin/enquiries/index.php')); }

try {
    if ($action === 'delete') {
        ContactSubmission::softDelete($id);
        flash_set('success', 'Enquiry deleted. You can restore it from Deleted.');
        redirect(base_url('admin/enquiries/index.php'));
    } elseif ($action === 'restore') {
        ContactSubmission::restore($id);
        flash_set('success', 'Enquiry restored.');
        if (($_POST['return'] ?? '') === 'deleted') {
            redirect(base_url('admin/enquiries/index.php?deleted=1'));
        }
    } elseif ($action === 'archive') {
        ContactSubmission::archive($id);
        flash_set('success', 'Enquiry archived.');
    } elseif ($action === 'unarchive') {
        ContactSubmission::unarchive($id);
        flash_set('success', 'Enquiry unarchived.');
    } else {
        $status = $_POST['status'] ?? '';
        ContactSubmission::updateStatus($id, $status);
        flash_set('success', 'Status updated to ' . $status . '.');
    }
} catch (\InvalidArgumentException $e) {
    flash_set('error', e($e->getMessage()));
} catch (\Throwable $e) {
    flash_set('error', 'An error occurred. Please try again.');
}

redirect(base_url('admin/enquiries/view.php?id=' . $id));
