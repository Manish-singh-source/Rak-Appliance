<?php
declare(strict_types=1);
require_once __DIR__ . '/../../admin/includes/auth-check.php';

// Filters from GET
$search         = trim($_GET['search'] ?? '');
$statusFilter   = $_GET['status'] ?? '';
$productFilter  = $_GET['product'] ?? '';
$stateFilter    = $_GET['state'] ?? '';
$dateFrom       = $_GET['date_from'] ?? '';
$sort           = $_GET['sort'] ?? 'created_at';
$dir            = $_GET['dir'] ?? 'desc';
$page           = max(1, (int)($_GET['page'] ?? 1));
$perPage        = 20;

$showDeleted = !empty($_GET['deleted']);
$filters = [
    'search'        => $search,
    'status'        => $statusFilter,
    'product'       => $productFilter,
    'state'         => $stateFilter,
    'date_from'     => $dateFrom,
    'sort'          => $sort,
    'dir'           => $dir,
    'deleted'  => !empty($_GET['deleted']) ? 1 : 0,
];

$result        = Registration::list($filters, $page, $perPage);
$registrations = $result['data'];
$pagination    = $result['pagination'];

$statuses      = Registration::statuses();
$products      = app_config()['products'];

$flashSuccess  = flash_get('success');
$flashError    = flash_get('error');

$adminName = $_SESSION['admin_name'] ?? 'Admin';
$pageTitle = 'OEM Enquiries';
require_once __DIR__ . '/../includes/header.php';

function sort_link(string $label, string $col, string $current, string $dir, array $filters): string {
    $newDir = ($current === $col && $dir === 'asc') ? 'desc' : 'asc';
    $arrow  = $current === $col ? ($dir === 'asc' ? ' ▲' : ' ▼') : '';
    $params = http_build_query(array_merge($filters, ['sort' => $col, 'dir' => $newDir]));
    return '<a href="?' . $params . '" class="text-decoration-none text-dark">' . htmlspecialchars($label) . $arrow . '</a>';
}

function status_badge_class(string $status): string {
    $map = [
        'New'         => 'badge-new',
        'Contacted'   => 'badge-contacted',
        'In Progress' => 'badge-inprogress',
        'Closed'      => 'badge-closed',
        'Spam'        => 'badge-spam',
    ];
    return 'badge-status ' . ($map[$status] ?? 'badge-closed');
}
?>

<div class="page-header d-flex align-items-center justify-content-between mb-4">
  <div>
    <h1 class="page-title">OEM Enquiries</h1>
    <p class="text-muted mb-0">Manage OEM enquiries</p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= $showDeleted ? 'index.php' : '?deleted=1' ?>" class="btn btn-sm <?= $showDeleted ? 'btn-danger' : 'btn-outline-danger' ?>">
      <?= $showDeleted ? '&larr; Back to list' : 'Deleted' ?>
    </a>
    <a href="export.php?<?= http_build_query(array_filter($filters)) ?>" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-download me-1"></i> Export CSV
    </a>
  </div>
</div>

<?php if ($showDeleted): ?>
<div class="alert alert-danger py-2 small">Showing deleted records. Use <strong>Restore</strong> to move one back to the list.</div>
<?php endif; ?>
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

<!-- Filter bar -->
<div class="filter-bar mb-4">
  <form method="get" class="row g-2 align-items-end">
    <?php if ($showDeleted): ?><input type="hidden" name="deleted" value="1"><?php endif; ?>
    <div class="col-12 col-md-5">
      <input type="text" name="search" class="form-control form-control-sm"
             placeholder="Name, company, email, ref…" value="<?= e($search) ?>">
    </div>
    <div class="col-6 col-md-2">
      <select name="status" class="form-select form-select-sm">
        <option value="">All Statuses</option>
        <?php foreach ($statuses as $s): ?>
        <option value="<?= e($s) ?>" <?= $statusFilter === $s ? 'selected' : '' ?>>
          <?= e($s) ?>
        </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <select name="product" class="form-select form-select-sm">
        <option value="">All Products</option>
        <?php foreach ($products as $p): ?>
        <option value="<?= e($p) ?>" <?= $productFilter === $p ? 'selected' : '' ?>><?= e($p) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <input type="date" name="date_from" class="form-control form-control-sm"
             value="<?= e($dateFrom) ?>" title="Date">
    </div>
    <div class="col-12 col-md-1 d-flex gap-1">
      <button type="submit" class="btn btn-primary btn-sm flex-fill">Filter</button>
      <a href="index.php" class="btn btn-outline-secondary btn-sm">✕</a>
    </div>
  </form>
</div>

<!-- Table -->
<div class="card shadow-sm">
  <div class="card-body p-0">
    <?php if (empty($registrations)): ?>
    <div class="text-center py-5 text-muted">
      <i class="bi bi-inbox fs-1 d-block mb-2"></i>
      No OEM enquiries found.
    </div>
    <?php else: ?>
    <div class="table-responsive">
      <table class="admin-table table table-hover mb-0">
        <thead>
          <tr>
            <th><?= sort_link('Reference', 'reference_number', $sort, $dir, $filters) ?></th>
            <th><?= sort_link('Name', 'full_name', $sort, $dir, $filters) ?></th>
            <th>Company</th>
            <th>Product</th>
            <th>Type</th>
            <th>State</th>
            <th>Status</th>
            <th><?= sort_link('Date', 'created_at', $sort, $dir, $filters) ?></th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($registrations as $reg): ?>
          <tr>
            <td><code class="text-muted small"><?= e($reg['reference_number']) ?></code></td>
            <td>
              <div class="fw-semibold"><?= e($reg['full_name']) ?></div>
              <div class="text-muted small"><?= e($reg['email']) ?></div>
            </td>
            <td><?= e($reg['company_name'] ?: '—') ?></td>
            <td><span class="small"><?= e($reg['product']) ?></span></td>
            <td><span class="badge bg-light text-dark border"><?= e($reg['purchase_type']) ?></span></td>
            <td><?= e($reg['state'] ?: '—') ?></td>
            <td>
              <span class="badge <?= status_badge_class($reg['status']) ?>">
                <?= e($reg['status']) ?>
              </span>
            </td>
            <td class="small text-muted"><?= date('d M Y', strtotime($reg['created_at'])) ?></td>
            <td class="text-nowrap">
              <a href="view.php?id=<?= (int)$reg['id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
              <form method="post" action="update-status.php" class="d-inline"
                    <?= $showDeleted ? '' : "onsubmit=\"return confirmAction('Delete this OEM enquiry? You can restore it later from Deleted.')\"" ?>>
                <?= csrf_field() ?>
                <input type="hidden" name="registration_id" value="<?= (int)$reg['id'] ?>">
                <?php if ($showDeleted): ?>
                <input type="hidden" name="action" value="restore">
                <input type="hidden" name="return" value="deleted">
                <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                <?php else: ?>
                <input type="hidden" name="action" value="delete">
                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                <?php endif; ?>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php if ($pagination['total_pages'] > 1): ?>
    <div class="d-flex align-items-center justify-content-between px-3 py-2 border-top">
      <div class="text-muted small">
        Showing <?= $pagination['from'] ?>â€“<?= $pagination['to'] ?> of <?= $pagination['total'] ?> enquiries
      </div>
      <nav>
        <ul class="pagination pagination-sm mb-0">
          <?php if ($pagination['current_page'] > 1): ?>
          <li class="page-item">
            <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['current_page'] - 1])) ?>">‹</a>
          </li>
          <?php endif; ?>
          <?php for ($p = max(1, $pagination['current_page'] - 2); $p <= min($pagination['total_pages'], $pagination['current_page'] + 2); $p++): ?>
          <li class="page-item <?= $p === $pagination['current_page'] ? 'active' : '' ?>">
            <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $p])) ?>"><?= $p ?></a>
          </li>
          <?php endfor; ?>
          <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
          <li class="page-item">
            <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['current_page'] + 1])) ?>">›</a>
          </li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
