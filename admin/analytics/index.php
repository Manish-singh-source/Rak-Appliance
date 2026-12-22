<?php
declare(strict_types=1);
require_once __DIR__ . '/../../admin/includes/auth-check.php';

$days = max(7, min(90, (int)($_GET['days'] ?? 30)));

$analytics   = null;
$gaConfigured = false;
$gaError     = '';
$summary     = [];
$sessions    = [];
$topPages    = [];
$sources     = [];

try {
    $analytics    = new AnalyticsService();
    $gaConfigured = $analytics->isConfigured();

    if ($gaConfigured) {
        $summaryData = $analytics->getSummary($days);
        $sessionData = $analytics->getSessionData($days);
        $pagesData   = $analytics->getTopPages($days);
        $sourcesData = $analytics->getTrafficSources($days);

        if (!empty($summaryData['error'])) {
            $gaError = 'Could not load Google Analytics data: ' . $summaryData['error'];
        }

        // Parse summary
        if (!empty($summaryData['rows'][0]['metricValues'])) {
            $mv = $summaryData['rows'][0]['metricValues'];
            $summary = [
                'sessions'       => number_format((int)($mv[0]['value'] ?? 0)),
                'users'          => number_format((int)($mv[1]['value'] ?? 0)),
                'new_users'      => number_format((int)($mv[2]['value'] ?? 0)),
                'pageviews'      => number_format((int)($mv[3]['value'] ?? 0)),
                'bounce_rate'    => round((float)($mv[4]['value'] ?? 0) * 100, 1) . '%',
                'avg_duration'   => gmdate('i:s', (int)($mv[5]['value'] ?? 0)),
            ];
        }

        // Parse daily session chart
        if (!empty($sessionData['rows'])) {
            foreach ($sessionData['rows'] as $row) {
                $date = $row['dimensionValues'][0]['value'] ?? '';
                if (strlen($date) === 8) {
                    $date = substr($date, 0, 4) . '-' . substr($date, 4, 2) . '-' . substr($date, 6, 2);
                }
                $sessions[] = [
                    'date'      => $date,
                    'sessions'  => (int)($row['metricValues'][0]['value'] ?? 0),
                    'pageviews' => (int)($row['metricValues'][1]['value'] ?? 0),
                    'users'     => (int)($row['metricValues'][2]['value'] ?? 0),
                ];
            }
        }

        // Parse top pages
        if (!empty($pagesData['rows'])) {
            foreach ($pagesData['rows'] as $row) {
                $topPages[] = [
                    'path'      => $row['dimensionValues'][0]['value'] ?? '',
                    'pageviews' => (int)($row['metricValues'][0]['value'] ?? 0),
                    'sessions'  => (int)($row['metricValues'][1]['value'] ?? 0),
                ];
            }
        }

        // Parse traffic sources
        if (!empty($sourcesData['rows'])) {
            foreach ($sourcesData['rows'] as $row) {
                $sources[] = [
                    'channel'  => $row['dimensionValues'][0]['value'] ?? 'Unknown',
                    'sessions' => (int)($row['metricValues'][0]['value'] ?? 0),
                ];
            }
        }
    }
} catch (\Throwable $e) {
    $gaError = 'Analytics service error: ' . $e->getMessage();
}

$oauthConnected = $analytics?->isOAuthConnected() ?? false;
$oauthEmail     = $analytics?->getConnectedEmail() ?? '';
$hasOAuthClient = $analytics?->hasOAuthClient() ?? false;

$flashType = flash_has('error') ? 'error' : 'success';
$flashMsg  = flash_get('success') ?: flash_get('error');

$adminName = $_SESSION['admin_name'] ?? 'Admin';
$pageTitle = 'Google Analytics';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header d-flex align-items-center justify-content-between mb-4">
  <div>
    <h1 class="page-title">Google Analytics</h1>
    <p class="text-muted mb-0">Website performance from GA4</p>
  </div>
  <div class="d-flex gap-2 align-items-center">
    <span class="text-muted small">Period:</span>
    <?php foreach ([7, 14, 30, 60, 90] as $d): ?>
    <a href="?days=<?= $d ?>" class="btn btn-sm <?= $days === $d ? 'btn-primary' : 'btn-outline-secondary' ?>"><?= $d ?>d</a>
    <?php endforeach; ?>
  </div>
</div>

<!-- Google account connection -->
<div class="card shadow-sm mb-4">
  <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-2">
    <?php if ($oauthConnected): ?>
      <div>
        <strong>Connected to Google</strong>
        <span class="text-muted">as <?= e($oauthEmail ?: 'your Google account') ?></span>
      </div>
      <form method="post" action="<?= e(base_url('admin/analytics/oauth-disconnect.php')) ?>" class="m-0">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-sm btn-outline-secondary">Disconnect</button>
      </form>
    <?php elseif ($hasOAuthClient): ?>
      <div>
        <strong>Google account not connected.</strong>
        <span class="text-muted">Sign in with an account that can view the GA4 property (e.g. inquiry@rakappliances.com).</span>
      </div>
      <a href="<?= e(base_url('admin/analytics/oauth-connect.php')) ?>" class="btn btn-sm btn-primary">Connect Google Analytics</a>
    <?php else: ?>
      <div class="text-muted small">
        To sign in with a Google account, place the OAuth client JSON from Google Cloud at
        <code>storage/google-oauth-client.json</code>.
      </div>
    <?php endif; ?>
  </div>
</div>

<?php if ($gaError): ?>
<div class="alert alert-danger"><?= e($gaError) ?></div>
<?php endif; ?>

<?php if (!$gaConfigured): ?>
<div class="alert alert-warning">
  <strong>Google Analytics is not configured.</strong><br>
  Edit <code>config/analytics.php</code> and set your <code>measurement_id</code>, <code>property_id</code>,
  and path to your service account JSON file to enable this dashboard.
  See <code>config/analytics.sample.php</code> for reference.
</div>
<?php else: ?>

<!-- Summary stats -->
<?php if (!empty($summary)): ?>
<div class="stat-grid mb-4">
  <div class="stat-card">
    <div class="stat-label">Sessions</div>
    <div class="stat-value"><?= $summary['sessions'] ?></div>
    <div class="stat-sub">Last <?= $days ?> days</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Users</div>
    <div class="stat-value"><?= $summary['users'] ?></div>
    <div class="stat-sub">Last <?= $days ?> days</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">New Users</div>
    <div class="stat-value"><?= $summary['new_users'] ?></div>
    <div class="stat-sub">Last <?= $days ?> days</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Pageviews</div>
    <div class="stat-value"><?= $summary['pageviews'] ?></div>
    <div class="stat-sub">Last <?= $days ?> days</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Bounce Rate</div>
    <div class="stat-value"><?= $summary['bounce_rate'] ?></div>
    <div class="stat-sub">Last <?= $days ?> days</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Avg. Session</div>
    <div class="stat-value"><?= $summary['avg_duration'] ?></div>
    <div class="stat-sub">mm:ss</div>
  </div>
</div>
<?php endif; ?>

<!-- Charts row -->
<div class="chart-grid mb-4">
  <div class="card shadow-sm">
    <div class="card-header py-3"><span class="fw-semibold">Sessions &amp; Pageviews (Daily)</span></div>
    <div class="card-body">
      <canvas id="sessionsChart" height="80"></canvas>
    </div>
  </div>
  <div class="card shadow-sm">
    <div class="card-header py-3"><span class="fw-semibold">Traffic Sources</span></div>
    <div class="card-body d-flex align-items-center justify-content-center">
      <?php if (!empty($sources)): ?>
      <canvas id="sourcesChart" height="200" style="max-width:280px"></canvas>
      <?php else: ?>
      <p class="text-muted">No source data available.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Top Pages -->
<?php if (!empty($topPages)): ?>
<div class="card shadow-sm mb-4">
  <div class="card-header py-3"><span class="fw-semibold">Top Pages</span></div>
  <div class="card-body p-0">
    <table class="admin-table table table-hover mb-0">
      <thead>
        <tr><th>Page</th><th class="text-end">Pageviews</th><th class="text-end">Sessions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($topPages as $pg): ?>
        <tr>
          <td class="small text-break"><?= e($pg['path']) ?></td>
          <td class="text-end small"><?= number_format($pg['pageviews']) ?></td>
          <td class="text-end small"><?= number_format($pg['sessions']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php if (!empty($sessions)): ?>
<script>
(function(){
  const labels  = <?= json_encode(array_column($sessions, 'date')) ?>;
  const sessD   = <?= json_encode(array_column($sessions, 'sessions')) ?>;
  const pvD     = <?= json_encode(array_column($sessions, 'pageviews')) ?>;

  new Chart(document.getElementById('sessionsChart'), {
    type: 'bar',
    data: {
      labels,
      datasets: [
        { label: 'Sessions', data: sessD, backgroundColor: 'rgba(8,127,123,.7)', borderRadius: 4 },
        { label: 'Pageviews', data: pvD, backgroundColor: 'rgba(8,127,123,.25)', borderRadius: 4 },
      ]
    },
    options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } }
  });
<?php if (!empty($sources)): ?>
  const srcLabels = <?= json_encode(array_column($sources, 'channel')) ?>;
  const srcData   = <?= json_encode(array_column($sources, 'sessions')) ?>;
  const palette   = ['#087f7b','#2aafa5','#58A494','#8dd4cf','#c0eeea','#0d4545','#1a8279','#4cbdb6','#b2e8e4','#daf4f2'];

  new Chart(document.getElementById('sourcesChart'), {
    type: 'doughnut',
    data: { labels: srcLabels, datasets: [{ data: srcData, backgroundColor: palette }] },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 12 } } } } }
  });
<?php endif; ?>
})();
</script>
<?php endif; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
