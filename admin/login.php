<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

$auth = Auth::instance();

// Already logged in
if ($auth->check()) {
    redirect(base_url('admin/dashboard.php'));
}

$error    = '';
$email    = '';
$ip       = get_client_ip();
$rl       = new RateLimit();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_enforce();

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    // Rate limit check
    if ($rl->isBlocked($ip, 'login')) {
        $secs  = $rl->remainingSeconds($ip, 'login');
        $mins  = (int) ceil($secs / 60);
        $error = "Too many login attempts. Please try again in {$mins} minute(s).";
    } elseif ($email === '' || $password === '') {
        $error = 'Please enter your email address and password.';
        $rl->check($ip, 'login');
    } else {
        if ($auth->attempt($email, $password, $remember)) {
            $rl->reset($ip, 'login');
            $redirect = $_SESSION['admin_redirect_after_login'] ?? base_url('admin/dashboard.php');
            unset($_SESSION['admin_redirect_after_login']);
            redirect($redirect);
        } else {
            $rl->check($ip, 'login');
            $error = 'Invalid email or password.';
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
<title>Admin Login | RAK Appliances</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<style>
  :root { --rak-primary:#58A494; --rak-dark:#087f7b; }
  body { background:linear-gradient(135deg,#0d4545,#108e85); min-height:100vh; display:flex; align-items:center; justify-content:center; font-family:Arial,sans-serif; }
  .login-card { width:100%; max-width:420px; background:#fff; border-radius:18px; padding:40px 36px; box-shadow:0 24px 64px rgba(0,0,0,.22); }
  .login-logo { text-align:center; margin-bottom:28px; }
  .login-logo img { height:52px; background:#0d4545; padding:10px 20px; border-radius:10px; }
  .login-logo h4 { margin:10px 0 0; color:#0d4545; font-size:18px; font-weight:700; }
  .login-logo p { margin:4px 0 0; color:#618a84; font-size:13px; }
  .form-label { font-size:13px; font-weight:600; color:#1f4a46; }
  .form-control { border-radius:9px; border-color:#cddeda; font-size:14px; height:44px; }
  .form-control:focus { border-color:var(--rak-primary); box-shadow:0 0 0 3px rgba(88,164,148,.18); }
  .btn-rak { background:var(--rak-dark); color:#fff; border:0; border-radius:30px; height:46px; font-weight:600; font-size:14px; transition:.2s; }
  .btn-rak:hover { background:#0a6b66; color:#fff; transform:translateY(-1px); }
  .forgot-link { font-size:13px; color:var(--rak-dark); }
  .alert-rak { background:#fff4f3; border:1px solid #f0c0bb; color:#8b2a22; border-radius:9px; font-size:13px; padding:11px 14px; }
  .remember-label { font-size:13px; color:#4a706b; }
</style>
</head>
<body>
<div class="login-card">
  <div class="login-logo">
    <img src="<?= e(base_url('assets/myimage/logo.png')) ?>" alt="RAK Appliances">
    <h4>RAK Appliances</h4>
    <p>Admin Panel</p>
  </div>

  <?php if ($error !== ''): ?>
    <div class="alert-rak mb-3" role="alert"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="post" action="login.php" novalidate>
    <?= csrf_field() ?>

    <div class="mb-3">
      <label class="form-label" for="email">Email Address</label>
      <input id="email" name="email" type="email" class="form-control"
             value="<?= e($email) ?>" autocomplete="email" required>
    </div>

    <div class="mb-3">
      <label class="form-label" for="password">Password</label>
      <div class="input-group">
        <input id="password" name="password" type="password" class="form-control"
               autocomplete="current-password" required>
        <button type="button" class="btn btn-outline-secondary" id="togglePassword"
                style="border-color:#cddeda;border-radius:0 9px 9px 0;" aria-label="Show password">
          Show
        </button>
      </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-4">
      <div class="form-check">
        <input id="remember" name="remember" type="checkbox" class="form-check-input">
        <label class="form-check-label remember-label" for="remember">Remember me</label>
      </div>
      <a href="forgot-password.php" class="forgot-link">Forgot password?</a>
    </div>

    <button type="submit" class="btn btn-rak w-100">Sign In</button>
  </form>
</div>
<script>
  const pwdInput = document.getElementById('password');
  const toggleBtn = document.getElementById('togglePassword');
  toggleBtn.addEventListener('click', () => {
    const isHidden = pwdInput.type === 'password';
    pwdInput.type = isHidden ? 'text' : 'password';
    toggleBtn.textContent = isHidden ? 'Hide' : 'Show';
    toggleBtn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
  });
</script>
</body>
</html>
