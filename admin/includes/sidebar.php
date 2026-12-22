<?php
// Determine which sidebar item is active
$currentUri = $_SERVER['REQUEST_URI'] ?? '';

function sidebar_active(string ...$patterns): string {
    global $currentUri;
    foreach ($patterns as $p) {
        if (strpos($currentUri, $p) !== false) return 'active';
    }
    return '';
}

// Unread counts for badges
try {
    $pdo = Database::getInstance();

    $newEnq = (int) $pdo->query(
        "SELECT COUNT(*) FROM contact_submissions
         WHERE source = 'business_enquiry'
           AND status = 'New' AND archived_at IS NULL"
    )->fetchColumn();

    $newReg = (int) $pdo->query(
        "SELECT COUNT(*) FROM registrations WHERE status = 'New' AND archived_at IS NULL"
    )->fetchColumn();

    $unreadMsg = (int) $pdo->query(
        "SELECT COUNT(*) FROM contact_submissions
         WHERE source IN ('contact_form','get_in_touch')
           AND read_at IS NULL AND archived_at IS NULL"
    )->fetchColumn();
} catch (\Throwable $e) {
    $newEnq = $newReg = $unreadMsg = 0;
}
?>

<nav class="admin-sidebar" id="adminSidebar">
  <div class="sidebar-header">
    <div class="sidebar-logo">
      <img src="<?= e(base_url('assets/myimage/logo.png')) ?>" alt="RAK">
    </div>
    <div class="sidebar-brand-text">
      RAK Appliances
      <span>Admin Panel</span>
    </div>
  </div>

  <div class="sidebar-nav">
    <span class="sidebar-label">Main</span>

    <a href="<?= e(base_url('admin/dashboard.php')) ?>"
       class="sidebar-item <?= sidebar_active('/admin/dashboard') ?>">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
        <rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
      </svg>
      Dashboard
    </a>

    <span class="sidebar-label">Submissions</span>

    <a href="<?= e(base_url('admin/enquiries/index.php')) ?>"
       class="sidebar-item <?= sidebar_active('/admin/enquiries') ?>">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
      </svg>
      Business Enquiries
      <?php if ($newEnq > 0): ?>
        <span class="sidebar-badge"><?= $newEnq > 99 ? '99+' : $newEnq ?></span>
      <?php endif; ?>
    </a>

    <a href="<?= e(base_url('admin/registrations/index.php')) ?>"
       class="sidebar-item <?= sidebar_active('/admin/registrations') ?>">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
        <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
      </svg>
      Vendor Registrations
      <?php if ($newReg > 0): ?>
        <span class="sidebar-badge"><?= $newReg > 99 ? '99+' : $newReg ?></span>
      <?php endif; ?>
    </a>

    <a href="<?= e(base_url('admin/contacts/index.php')) ?>"
       class="sidebar-item <?= sidebar_active('/admin/contacts') ?>">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
        <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
      </svg>
      Contact Messages
      <?php if ($unreadMsg > 0): ?>
        <span class="sidebar-badge"><?= $unreadMsg > 99 ? '99+' : $unreadMsg ?></span>
      <?php endif; ?>
    </a>

    <span class="sidebar-label">Analytics</span>

    <a href="<?= e(base_url('admin/analytics/index.php')) ?>"
       class="sidebar-item <?= sidebar_active('/admin/analytics') ?>">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
      </svg>
      Google Analytics
    </a>

    <span class="sidebar-label">Account</span>

    <a href="<?= e(base_url('admin/profile/index.php')) ?>"
       class="sidebar-item <?= sidebar_active('/admin/profile') ?>">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
      </svg>
      My Profile
    </a>
  </div>

  <div class="sidebar-footer">
    <form method="post" action="<?= e(base_url('admin/logout.php')) ?>">
      <?= csrf_field() ?>
      <button type="submit" class="sidebar-item w-100 border-0 bg-transparent text-start"
              style="color:rgba(255,255,255,.65);font-family:inherit;">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        Sign Out
      </button>
    </form>
  </div>
</nav>
