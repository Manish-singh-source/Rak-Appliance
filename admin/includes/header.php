<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="robots" content="noindex, nofollow">
<?php $iconBase = base_url("assets/myimage/"); require __DIR__ . "/../../includes/favicon.php"; ?>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Admin') ?> | RAK Appliances Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= e(base_url('admin/assets/css/admin.css')) ?>?v=2">
</head>
<body>

<?php
// Flash toast trigger
$_flashMsg  = flash_get('success') ?: flash_get('error');
$_flashType = flash_has('error') ? 'error' : (isset($_SESSION['flash']['error_msg']) ? 'error' : 'success');
// Re-get since flash_get consumed it
$_flashMsg  = $flashMsg ?? '';
?>

<?php if (!empty($flashMsg)): ?>
<div id="flashToast"
     data-message="<?= e($flashMsg) ?>"
     data-type="<?= e($flashType ?? 'success') ?>"
     style="display:none;"></div>
<?php endif; ?>

<!-- Sidebar backdrop (mobile) -->
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<!-- Sidebar -->
<?php require __DIR__ . '/sidebar.php'; ?>

<!-- Topbar -->
<header class="admin-topbar">
  <div class="topbar-brand">
    <img src="<?= e(base_url('assets/myimage/logo.png')) ?>" alt="RAK">
    <span style="font-size:14px;font-weight:700;color:#0d4545;">RAK Admin</span>
  </div>

  <button class="topbar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
      <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
    </svg>
  </button>

  <span class="topbar-title"><?= e($pageTitle ?? 'Dashboard') ?></span>

  <div class="topbar-right">
    <div class="topbar-badge">
      <button class="topbar-icon-btn" aria-label="Website" onclick="window.open('<?= e(base_url()) ?>', '_blank')" title="View website">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg>
      </button>
    </div>

    <!-- Profile dropdown -->
    <div class="position-relative">
      <button class="topbar-profile" id="profileDropdownTrigger" type="button">
        <div class="profile-avatar">
          <?= e(strtoupper(substr($auth->name(), 0, 2))) ?>
        </div>
        <span><?= e($auth->name()) ?></span>
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
      </button>

      <div class="profile-dropdown" id="profileDropdown">
        <div class="pd-item" onclick="location.href='<?= e(base_url('admin/profile/index.php')) ?>'">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          My Profile
        </div>
        <div class="pd-item" onclick="location.href='<?= e(base_url('admin/profile/change-password.php')) ?>'">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          Change Password
        </div>
        <div class="pd-divider"></div>
        <form method="post" action="<?= e(base_url('admin/logout.php')) ?>">
          <?= csrf_field() ?>
          <button type="submit" class="pd-item danger w-100 border-0 bg-transparent text-start" style="padding:9px 12px;">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Sign Out
          </button>
        </form>
      </div>
    </div>
  </div>
</header>

<!-- Main content wrapper -->
<main class="admin-main">
