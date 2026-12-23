<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

if (Auth::instance()->check()) {
    redirect(base_url('admin/dashboard.php'));
}

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_enforce();

    $email = trim($_POST['email'] ?? '');
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $auth  = Auth::instance();
        $token = $auth->createPasswordResetToken($email);

        // Always show success to prevent email enumeration
        if ($token !== null) {
            // Queue/send reset email via MailService
            try {
                (new MailService())->sendPasswordReset($email, $token);
            } catch (\Throwable $e) {
                error_log('Password reset email failed: ' . $e->getMessage());
            }
        }

        $success = true;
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
<title>Forgot Password | RAK Appliances Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<style>
  :root { --rak-dark:#087f7b; }
  body { background:linear-gradient(135deg,#0d4545,#108e85); min-height:100vh; display:flex; align-items:center; justify-content:center; font-family:Arial,sans-serif; }
  .card { width:100%; max-width:420px; border-radius:18px; padding:40px 36px; box-shadow:0 24px 64px rgba(0,0,0,.22); }
  .form-control { border-radius:9px; border-color:#cddeda; font-size:14px; height:44px; }
  .form-control:focus { border-color:#58A494; box-shadow:0 0 0 3px rgba(88,164,148,.18); }
  .btn-rak { background:var(--rak-dark); color:#fff; border:0; border-radius:30px; height:46px; font-weight:600; font-size:14px; }
  .btn-rak:hover { background:#0a6b66; color:#fff; }
</style>
</head>
<body>
<div class="card bg-white">
  <h4 class="mb-1" style="color:#0d4545;font-weight:700;">Reset Password</h4>
  <p class="text-muted mb-4" style="font-size:13px;">Enter your admin email to receive a reset link.</p>

  <?php if ($success): ?>
    <div class="alert alert-success" style="border-radius:9px;font-size:13px;">
      If that email is registered, a password reset link has been sent.
    </div>
    <a href="login.php" class="btn btn-rak w-100 mt-2">Back to Login</a>
  <?php else: ?>
    <?php if ($error !== ''): ?>
      <div class="alert alert-danger" style="border-radius:9px;font-size:13px;"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="forgot-password.php">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" style="font-size:13px;font-weight:600;color:#1f4a46;">Email Address</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-rak w-100">Send Reset Link</button>
    </form>
    <div class="text-center mt-3">
      <a href="login.php" style="font-size:13px;color:#087f7b;">Back to Login</a>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
