<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

if (Auth::instance()->check()) {
    redirect(base_url('admin/dashboard.php'));
}

$auth    = Auth::instance();
$token   = trim($_GET['token'] ?? '');
$error   = '';
$success = false;

// Validate token exists and is not expired
$record = $token !== '' ? $auth->verifyResetToken($token) : null;

if ($record === null) {
    $error = 'This password reset link is invalid or has expired.';
}

if ($record !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_enforce();

    $newPassword     = $_POST['password'] ?? '';
    $confirmPassword = $_POST['password_confirm'] ?? '';

    if (strlen($newPassword) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        if ($auth->resetPassword($token, $newPassword)) {
            $success = true;
        } else {
            $error = 'Failed to reset password. The link may have expired.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="robots" content="noindex, nofollow">
<?php $iconBase = "../assets/myimage/"; require __DIR__ . "/../includes/favicon.php"; ?>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password | RAK Appliances Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<style>
  body { background:linear-gradient(135deg,#0d4545,#108e85); min-height:100vh; display:flex; align-items:center; justify-content:center; font-family:Arial,sans-serif; }
  .card { width:100%; max-width:420px; border-radius:18px; padding:40px 36px; box-shadow:0 24px 64px rgba(0,0,0,.22); }
  .form-control { border-radius:9px; border-color:#cddeda; font-size:14px; height:44px; }
  .form-control:focus { border-color:#58A494; box-shadow:0 0 0 3px rgba(88,164,148,.18); }
  .btn-rak { background:#087f7b; color:#fff; border:0; border-radius:30px; height:46px; font-weight:600; font-size:14px; }
  .btn-rak:hover { background:#0a6b66; color:#fff; }
</style>
</head>
<body>
<div class="card bg-white">
  <h4 class="mb-1" style="color:#0d4545;font-weight:700;">Set New Password</h4>
  <p class="text-muted mb-4" style="font-size:13px;">Enter a new password for your admin account.</p>

  <?php if ($success): ?>
    <div class="alert alert-success" style="border-radius:9px;font-size:13px;">
      Password changed successfully.
    </div>
    <a href="login.php" class="btn btn-rak w-100 mt-2">Sign In</a>
  <?php elseif ($error !== '' && $record === null): ?>
    <div class="alert alert-danger" style="border-radius:9px;font-size:13px;"><?= e($error) ?></div>
    <a href="forgot-password.php" class="btn btn-rak w-100 mt-2">Request New Link</a>
  <?php else: ?>
    <?php if ($error !== ''): ?>
      <div class="alert alert-danger" style="border-radius:9px;font-size:13px;"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="reset-password.php?token=<?= urlencode($token) ?>">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" style="font-size:13px;font-weight:600;color:#1f4a46;">New Password</label>
        <input type="password" name="password" class="form-control" minlength="8" required>
        <div class="form-text" style="font-size:11px;">Minimum 8 characters</div>
      </div>
      <div class="mb-4">
        <label class="form-label" style="font-size:13px;font-weight:600;color:#1f4a46;">Confirm Password</label>
        <input type="password" name="password_confirm" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-rak w-100">Change Password</button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
