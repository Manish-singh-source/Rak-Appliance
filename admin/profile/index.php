<?php
declare(strict_types=1);
require_once __DIR__ . '/../../admin/includes/auth-check.php';

$auth     = Auth::instance();
$adminId  = (int)$_SESSION['admin_id'];
$admin    = $auth->findById($adminId);

if (!$admin) {
    flash_set('error', 'Admin not found.');
    redirect(base_url('admin/dashboard.php'));
}

$flashSuccess = flash_get('success');
$flashError   = flash_get('error');

// Handle profile update POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_enforce();

    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || strlen($name) > 120) {
        flash_set('error', 'Name is required and must be under 120 characters.');
        redirect(base_url('admin/profile/index.php'));
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 180) {
        flash_set('error', 'A valid email address is required.');
        redirect(base_url('admin/profile/index.php'));
    }

    try {
        $auth->updateProfile($adminId, $name, $email);
        $_SESSION['admin_name']  = $name;
        $_SESSION['admin_email'] = $email;
        flash_set('success', 'Profile updated successfully.');
    } catch (\Throwable $e) {
        flash_set('error', 'Could not update profile. Email may already be in use.');
    }
    redirect(base_url('admin/profile/index.php'));
}

$adminName = $_SESSION['admin_name'] ?? 'Admin';
$pageTitle = 'My Profile';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header mb-4">
  <h1 class="page-title">My Profile</h1>
  <p class="text-muted mb-0">Update your name and email address</p>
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
  <div class="col-lg-6">
    <div class="card shadow-sm mb-4">
      <div class="card-header py-3"><span class="fw-semibold">Profile Information</span></div>
      <div class="card-body">
        <form method="post" action="">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="name" class="form-label">Full Name *</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="<?= e($admin['name']) ?>" required maxlength="120">
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email Address *</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="<?= e($admin['email']) ?>" required maxlength="180">
          </div>
          <div class="mb-3">
            <label class="form-label">Last Login</label>
            <div class="text-muted">
              <?= $admin['last_login_at'] ? date('d M Y, H:i', strtotime($admin['last_login_at'])) : 'Never' ?>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Account Created</label>
            <div class="text-muted"><?= date('d M Y', strtotime($admin['created_at'])) ?></div>
          </div>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-header py-3"><span class="fw-semibold">Security</span></div>
      <div class="card-body">
        <p class="text-muted small mb-3">Change your password to keep your account secure.</p>
        <a href="change-password.php" class="btn btn-outline-secondary">Change Password</a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
