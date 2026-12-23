<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth-check.php';

$pageTitle = 'Dashboard';
$flashMsg  = flash_get('success') ?: flash_get('error');
$flashType = 'success';

$pdo = Database::getInstance();

// ── Stats ─────────────────────────────────────────────────────
$today = date('Y-m-d');

// Registrations
$totalReg     = (int) $pdo->query("SELECT COUNT(*) FROM registrations WHERE archived_at IS NULL AND deleted_at IS NULL")->fetchColumn();
$newReg       = (int) $pdo->query("SELECT COUNT(*) FROM registrations WHERE status='New' AND archived_at IS NULL AND deleted_at IS NULL")->fetchColumn();
$todayReg     = (int) $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE DATE(created_at)=? AND archived_at IS NULL AND deleted_at IS NULL")->execute([$today]) ? (int) $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE DATE(created_at)=? AND archived_at IS NULL AND deleted_at IS NULL")->execute([$today]) : 0;

// Re-query today counts properly
$stmtTodayReg = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE DATE(created_at)=? AND archived_at IS NULL AND deleted_at IS NULL");
$stmtTodayReg->execute([$today]);
$todayReg = (int) $stmtTodayReg->fetchColumn();

// Get in Touch messages
$totalMsg   = (int) $pdo->query("SELECT COUNT(*) FROM contact_submissions WHERE source IN ('contact_form','get_in_touch') AND archived_at IS NULL AND deleted_at IS NULL")->fetchColumn();
$unreadMsg  = (int) $pdo->query("SELECT COUNT(*) FROM contact_submissions WHERE source IN ('contact_form','get_in_touch') AND read_at IS NULL AND archived_at IS NULL AND deleted_at IS NULL")->fetchColumn();
$getInTouch = (int) $pdo->query("SELECT COUNT(*) FROM contact_submissions WHERE source='get_in_touch' AND archived_at IS NULL AND deleted_at IS NULL")->fetchColumn();

// ── Monthly charts (last 6 months) ───────────────────────────
$months = [];
$regData = [];
for ($i = 5; $i >= 0; $i--) {
    $m     = date('Y-m', strtotime("-{$i} months"));
    $months[] = date('M Y', strtotime($m . '-01'));

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE DATE_FORMAT(created_at,'%Y-%m')=? AND archived_at IS NULL AND deleted_at IS NULL");
    $stmt->execute([$m]); $regData[] = (int)$stmt->fetchColumn();

}

// ── Recent records ────────────────────────────────────────────
$recentReg = $pdo->query(
    "SELECT id, reference_number, full_name, product, status, created_at
     FROM registrations WHERE archived_at IS NULL AND deleted_at IS NULL
     ORDER BY created_at DESC LIMIT 5"
)->fetchAll();

$recentMsg = $pdo->query(
    "SELECT id, reference_number, name, source, read_at, status, created_at
     FROM contact_submissions
     WHERE source IN ('contact_form','get_in_touch') AND archived_at IS NULL AND deleted_at IS NULL
     ORDER BY created_at DESC LIMIT 5"
)->fetchAll();

// ── Google Analytics (GA4) — last 7 days ─────────────────────
$gaDays       = 7;
$gaConfigured = false;
$gaError      = '';
$gaSummary    = [];
$gaDaily      = ['labels' => [], 'users' => []];
try {
    $ga           = new AnalyticsService();
    $gaConfigured = $ga->isConfigured();
    if ($gaConfigured) {
        $sum = $ga->getSummary($gaDays);
        if (!empty($sum['error'])) {
            $gaError = $sum['error'];
        } else {
            $mv = $sum['rows'][0]['metricValues'] ?? [];
            $gaSummary = [
                'Active Users' => number_format((int)($mv[1]['value'] ?? 0)),
                'New Users'    => number_format((int)($mv[2]['value'] ?? 0)),
                'Sessions'     => number_format((int)($mv[0]['value'] ?? 0)),
                'Page Views'   => number_format((int)($mv[3]['value'] ?? 0)),
            ];
            foreach (($ga->getSessionData($gaDays)['rows'] ?? []) as $row) {
                $d = $row['dimensionValues'][0]['value'] ?? '';
                $gaDaily['labels'][] = strlen($d) === 8 ? date('d M', strtotime($d)) : $d;
                $gaDaily['users'][]  = (int)($row['metricValues'][2]['value'] ?? 0);
            }
        }
    }
} catch (\Throwable $e) {
    $gaError = $e->getMessage();
}

function statusBadge(string $status): string {
    $map = [
        'New'         => 'badge-new',
        'Contacted'   => 'badge-contacted',
        'In Progress' => 'badge-inprogress',
        'Resolved'    => 'badge-resolved',
        'Closed'      => 'badge-closed',
        'Spam'        => 'badge-spam',
    ];
    $cls = $map[$status] ?? 'badge-closed';
    return '<span class="badge-status ' . $cls . '">' . e($status) . '</span>';
}

require __DIR__ . '/includes/header.php';
?>

<!-- Breadcrumb -->
<nav class="admin-breadcrumb">
  <span class="current">Dashboard</span>
</nav>

<div class="page-header">
  <div>
    <h1>Dashboard</h1>
    <p>Welcome back, <?= e($auth->name()) ?>. Here's what's happening.</p>
  </div>
  <div class="page-header-actions">
    <a href="<?= e(base_url('admin/registrations/index.php')) ?>" class="btn-rak">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      View OEM Enquiries
    </a>
  </div>
</div>

<!-- ── Stat cards ─────────────────────────────────────────── -->
<div class="stat-grid" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">

  <div class="stat-card stat-card--reg">
    <div class="stat-card-top">
      <div>
        <div class="stat-label">OEM Enquiries</div>
      </div>
      <div class="stat-icon">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
    </div>
    <div class="stat-value"><?= $totalReg ?></div>
    <div class="stat-meta">
      <span class="stat-new"><?= $newReg ?> New</span>
      <span class="stat-sub">· <?= $todayReg ?> today</span>
    </div>
  </div>

  <div class="stat-card stat-card--msg">
    <div class="stat-card-top">
      <div>
        <div class="stat-label">Get in Touch</div>
      </div>
      <div class="stat-icon">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
      </div>
    </div>
    <div class="stat-value"><?= $totalMsg ?></div>
    <div class="stat-meta">
      <?php if ($unreadMsg > 0): ?>
        <span class="stat-unread"><?= $unreadMsg ?> Unread</span>
      <?php else: ?>
        <span class="stat-new">All Read</span>
      <?php endif; ?>
      <span class="stat-sub">· <?= $getInTouch ?> get-in-touch</span>
    </div>
  </div>

</div>

<!-- ── Charts ─────────────────────────────────────────────── -->
<div class="chart-grid" style="grid-template-columns:1fr;">
  <div class="chart-card">
    <h5>Monthly OEM Enquiries (last 6 months)</h5>
    <canvas id="chartRegistrations" height="90"></canvas>
  </div>
</div>

<!-- ── Website analytics (GA4) ────────────────────────────── -->
<div class="admin-card">
  <div class="admin-card-head">
    <h5 class="admin-card-title">Website Analytics · last <?= $gaDays ?> days</h5>
    <a href="<?= e(base_url('admin/analytics/index.php')) ?>" class="btn-rak-outline" style="font-size:12px;padding:5px 13px;">Full report</a>
  </div>
  <?php if (!$gaConfigured): ?>
    <div class="empty-state" style="padding:24px 20px;">
      <p>Google Analytics is not connected yet. Add the service account key file at
        <code>storage/google-service-account.json</code> (see GOOGLE-ANALYTICS-SETUP.md).</p>
    </div>
  <?php elseif ($gaError): ?>
    <div class="empty-state" style="padding:24px 20px;">
      <p style="color:#c0392b;">Could not load Google Analytics data: <?= e($gaError) ?></p>
      <p><a href="<?= e(base_url('admin/analytics/index.php')) ?>">Connect a Google account on the Google Analytics page</a></p>
    </div>
  <?php else: ?>
    <div class="stat-grid" style="grid-template-columns:repeat(4,1fr);padding:16px;">
      <?php foreach ($gaSummary as $label => $val): ?>
        <div class="stat-card stat-card--enq">
          <div class="stat-label"><?= e($label) ?></div>
          <div class="stat-value"><?= e($val) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if ($gaDaily['labels']): ?>
      <div style="padding:0 16px 16px;"><canvas id="chartGaUsers" height="60"></canvas></div>
    <?php endif; ?>
  <?php endif; ?>
</div>

<!-- ── Recent data tables ─────────────────────────────────── -->
<div class="tables-grid" style="grid-template-columns:1fr;">
  <!-- Recent OEM Enquiries -->
  <div>
    <div class="admin-card">
      <div class="admin-card-head">
        <h5 class="admin-card-title">Recent OEM Enquiries</h5>
        <a href="<?= e(base_url('admin/registrations/index.php')) ?>" class="btn-rak-outline" style="font-size:12px;padding:5px 13px;">View all</a>
      </div>
      <?php if (empty($recentReg)): ?>
        <div class="empty-state" style="padding:30px 20px;">
          <p>No OEM enquiries yet.</p>
        </div>
      <?php else: ?>
        <table class="admin-table">
          <thead><tr><th>Ref</th><th>Name</th><th>Product</th><th>Status</th></tr></thead>
          <tbody>
          <?php foreach ($recentReg as $r): ?>
            <tr>
              <td><a href="<?= e(base_url('admin/registrations/view.php?id=' . $r['id'])) ?>" class="ref-badge"><?= e($r['reference_number']) ?></a></td>
              <td><?= e($r['full_name']) ?></td>
              <td style="font-size:12px;"><?= e($r['product']) ?></td>
              <td><?= statusBadge($r['status']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Recent Get in Touch messages -->
<div class="admin-card">
  <div class="admin-card-head">
    <h5 class="admin-card-title">Recent Get in Touch Messages</h5>
    <a href="<?= e(base_url('admin/contacts/index.php')) ?>" class="btn-rak-outline" style="font-size:12px;padding:5px 13px;">View all</a>
  </div>
  <?php if (empty($recentMsg)): ?>
    <div class="empty-state" style="padding:30px 20px;"><p>No Get in Touch messages yet.</p></div>
  <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>Ref</th><th>Name</th><th>Source</th><th>Read</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
      <?php foreach ($recentMsg as $r): ?>
        <tr>
          <td><a href="<?= e(base_url('admin/contacts/view.php?id=' . $r['id'])) ?>" class="ref-badge"><?= e($r['reference_number']) ?></a></td>
          <td><?= e($r['name']) ?></td>
          <td style="font-size:11px;color:#7a9a96;">Get in Touch</td>
          <td><?= $r['read_at'] ? '<span style="color:#1b7a4a;font-size:12px;">✓ Read</span>' : '<span style="color:#c0392b;font-size:12px;font-weight:600;">Unread</span>' ?></td>
          <td><?= statusBadge($r['status']) ?></td>
          <td style="font-size:12px;color:#7a9a96;"><?= e(date('d M Y', strtotime($r['created_at']))) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<script>
(function(){
  var months = <?= json_encode($months) ?>;
  var regData = <?= json_encode($regData) ?>;

  var opts = {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
      x: { grid: { display: false }, ticks: { font: { size: 11 } } },
      y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: '#eef4f2' } }
    }
  };

  new Chart(document.getElementById('chartRegistrations'), {
    type: 'line',
    data: {
      labels: months,
      datasets: [{
        data: regData,
        borderColor: '#008B8B',
        backgroundColor: 'rgba(0,139,139,.08)',
        borderWidth: 2.5,
        pointBackgroundColor: '#008B8B',
        tension: .3,
        fill: true
      }]
    },
    options: opts
  });

  var gaEl = document.getElementById('chartGaUsers');
  if (gaEl) {
    new Chart(gaEl, {
      type: 'line',
      data: {
        labels: <?= json_encode($gaDaily['labels']) ?>,
        datasets: [{
          label: 'Users',
          data: <?= json_encode($gaDaily['users']) ?>,
          borderColor: '#087f7b',
          backgroundColor: 'rgba(8,127,123,.08)',
          borderWidth: 2.5,
          pointBackgroundColor: '#087f7b',
          tension: .3,
          fill: true
        }]
      },
      options: opts
    });
  }
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
