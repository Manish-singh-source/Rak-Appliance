<?php
declare(strict_types=1);
require_once __DIR__ . '/../../admin/includes/auth-check.php';

$flashSuccess = flash_get('success');
$flashError   = flash_get('error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_enforce();

    $current  = $_POST['current_password'] ?? '';
    $new      = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($current === '' || $new === '' || $confirm === '') {
        flash_set('error', 'All fields are required.');
        redirect(base_url('admin/profile/change-password.php'));
    }
    if (strlen($new) < 8) {
        flash_set('error', 'New password must be at least 8 characters.');
        redirect(base_url('admin/profile/change-password.php'));
    }
    if ($new !== $confirm) {
        flash_set('error', 'New passwords do not match.');
        redirect(base_url('admin/profile/change-password.php'));
    }

    $auth    = Auth::instance();
    $adminId = (int)$_SESSION['admin_id'];

    try {
        $auth->changePassword($adminId, $current, $new);
        flash_set('success', 'Password changed successfully.');
        redirect(base_url('admin/profile/index.php'));
    } catch (\InvalidArgumentException $e) {
        flash_set('error', e($e->getMessage()));
        redirect(base_url('admin/profile/change-password.php'));
    } catch (\Throwable $e) {
        flash_set('error', 'An error occurred. Please try again.');
        redirect(base_url('admin/profile/change-password.php'));
    }
}

$adminName = $_SESSION['admin_name'] ?? 'Admin';
$pageTitle = 'Change Password';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex align-items-center gap-2 mb-4">
  <a href="index.php" class="btn btn-sm btn-outline-secondary">← Back</a>
  <h1 class="page-title mb-0 ms-2">Change Password</h1>
</div>

<?php if ($flashSuccess): ?>
<div class="alert alert-success alert-dismissible fade show">
  <?= e($flashSuccess) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<?php if ($flashError): ?>
<div class="alert alert-danger alert-dismissible fade show">
  <?= e($flashError) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row">
  <div class="col-lg-5">
    <div class="card shadow-sm">
      <div class="card-header py-3"><span class="fw-semibold">Change Password</span></div>
      <div class="card-body">
        <form method="post" action="">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="current_password" class="form-label">Current Password *</label>
            <input type="password" id="current_password" name="current_password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="new_password" class="form-label">New Password * <small class="text-muted">(min 8 chars)</small></label>
            <input type="password" id="new_password" name="new_password" class="form-control" required minlength="8">
          </div>
          <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm New Password *</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required minlength="8">
          </div>
          <button type="submit" class="btn btn-primary">Update Password</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
