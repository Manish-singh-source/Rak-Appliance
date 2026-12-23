<?php
declare(strict_types=1);
require_once __DIR__ . '/../../admin/includes/auth-check.php';

$search       = trim($_GET['search'] ?? '');
$statusFilter = $_GET['status'] ?? '';
$sourceFilter = $_GET['source'] ?? '';
$unreadOnly   = !empty($_GET['unread']);
$dateFrom     = $_GET['date_from'] ?? '';
$sort         = $_GET['sort'] ?? 'created_at';
$dir          = $_GET['dir'] ?? 'desc';
$page         = max(1, (int)($_GET['page'] ?? 1));
$perPage      = 20;

$showDeleted = !empty($_GET['deleted']);
$filters = [
    'search'      => $search,
    'status'      => $statusFilter,
    'sources'     => ['contact_form', 'get_in_touch'],
    'source'      => $sourceFilter && in_array($sourceFilter, ['contact_form','get_in_touch'], true) ? $sourceFilter : '',
    'unread_only' => $unreadOnly,
    'date_from'   => $dateFrom,
    'sort'        => $sort,
    'dir'         => $dir,
    'deleted'  => !empty($_GET['deleted']) ? 1 : 0,
];
if ($filters['source']) unset($filters['sources']);

$result   = ContactSubmission::list($filters, $page, $perPage);
$contacts = $result['data'];
$pagination = $result['pagination'];

$statuses    = ContactSubmission::statuses();
$flashSuccess= flash_get('success');
$flashError  = flash_get('error');

$adminName = $_SESSION['admin_name'] ?? 'Admin';
$pageTitle = 'Get in Touch';
require_once __DIR__ . '/../includes/header.php';

function ct_sort(string $label, string $col, string $current, string $dir, array $filters): string {
    $newDir = ($current === $col && $dir === 'asc') ? 'desc' : 'asc';
    $arrow  = $current === $col ? ($dir === 'asc' ? ' ▲' : ' ▼') : '';
    $params = http_build_query(array_merge($filters, ['sort' => $col, 'dir' => $newDir]));
    return '<a href="?' . $params . '" class="text-decoration-none text-dark">' . htmlspecialchars($label) . $arrow . '</a>';
}

function ct_badge(string $status): string {
    $map = ['New'=>'badge-new','Contacted'=>'badge-contacted','In Progress'=>'badge-inprogress',
            'Resolved'=>'badge-resolved','Closed'=>'badge-closed','Spam'=>'badge-spam'];
    return 'badge-status ' . ($map[$status] ?? 'badge-closed');
}
?>

<div class="page-header d-flex align-items-center justify-content-between mb-4">
  <div>
    <h1 class="page-title">Get in Touch</h1>
    <p class="text-muted mb-0">Messages from the contact page and Get in Touch buttons</p>
  </div>
  <div class="d-flex gap-2">
    <a href="?<?= http_build_query(array_merge($filters, ['unread' => 1])) ?>"
       class="btn btn-sm <?= $unreadOnly ? 'btn-warning' : 'btn-outline-warning' ?>">
      Unread Only
    </a>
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

<div class="filter-bar mb-4">
  <form method="get" class="row g-2 align-items-end">
    <?php if ($showDeleted): ?><input type="hidden" name="deleted" value="1"><?php endif; ?>
    <div class="col-12 col-md-4">
      <input type="text" name="search" class="form-control form-control-sm"
             placeholder="Name, email, subject, reference…" value="<?= e($search) ?>">
    </div>
    <div class="col-6 col-md-2">
      <select name="status" class="form-select form-select-sm">
        <option value="">All Statuses</option>
        <?php foreach ($statuses as $s): ?>
        <option value="<?= e($s) ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= e($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <select name="source" class="form-select form-select-sm">
        <option value="">All Sources</option>
        <option value="contact_form" <?= $sourceFilter === 'contact_form' ? 'selected' : '' ?>>Get in Touch (Contact Page)</option>
        <option value="get_in_touch" <?= $sourceFilter === 'get_in_touch' ? 'selected' : '' ?>>Get in Touch (Button)</option>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <input type="date" name="date_from" class="form-control form-control-sm" value="<?= e($dateFrom) ?>" title="Date">
    </div>
    <div class="col-12 col-md-2 d-flex gap-1">
      <button type="submit" class="btn btn-primary btn-sm flex-fill">Filter</button>
      <a href="index.php" class="btn btn-outline-secondary btn-sm">✕</a>
    </div>
  </form>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <?php if (empty($contacts)): ?>
    <div class="text-center py-5 text-muted">
      <i class="bi bi-inbox fs-1 d-block mb-2"></i>No Get in Touch messages found.
    </div>
    <?php else: ?>
    <div class="table-responsive">
      <table class="admin-table table table-hover mb-0">
        <thead>
          <tr>
            <th><?= ct_sort('Reference', 'reference_number', $sort, $dir, $filters) ?></th>
            <th><?= ct_sort('Name', 'name', $sort, $dir, $filters) ?></th>
            <th>Subject</th>
            <th>Source</th>
            <th>Status</th>
            <th><?= ct_sort('Date', 'created_at', $sort, $dir, $filters) ?></th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($contacts as $ct): ?>
          <tr class="<?= !$ct['read_at'] ? 'table-warning' : '' ?>">
            <td><code class="text-muted small"><?= e($ct['reference_number']) ?></code></td>
            <td>
              <div class="fw-semibold">
                <?= e($ct['name']) ?>
                <?php if (!$ct['read_at']): ?><span class="badge bg-warning text-dark ms-1 small">New</span><?php endif; ?>
              </div>
              <div class="text-muted small"><?= e($ct['email']) ?></div>
            </td>
            <td class="small"><?= e($ct['subject'] ?: '—') ?></td>
            <td>
              <span class="badge bg-secondary bg-opacity-10 text-secondary border small">
                Get in Touch
              </span>
            </td>
            <td><span class="badge <?= ct_badge($ct['status']) ?>"><?= e($ct['status']) ?></span></td>
            <td class="small text-muted"><?= date('d M Y', strtotime($ct['created_at'])) ?></td>
            <td class="text-nowrap">
              <a href="view.php?id=<?= (int)$ct['id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
              <form method="post" action="update-status.php" class="d-inline"
                    <?= $showDeleted ? '' : "onsubmit=\"return confirmAction('Delete this message? You can restore it later from Deleted.')\"" ?>>
                <?= csrf_field() ?>
                <input type="hidden" name="submission_id" value="<?= (int)$ct['id'] ?>">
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
    <?php if ($pagination['total_pages'] > 1): ?>
    <div class="d-flex align-items-center justify-content-between px-3 py-2 border-top">
      <div class="text-muted small">
        Showing <?= $pagination['from'] ?>–<?= $pagination['to'] ?> of <?= $pagination['total'] ?>
      </div>
      <nav>
        <ul class="pagination pagination-sm mb-0">
          <?php if ($pagination['current_page'] > 1): ?>
          <li class="page-item"><a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['current_page'] - 1])) ?>">‹</a></li>
          <?php endif; ?>
          <?php for ($p = max(1, $pagination['current_page'] - 2); $p <= min($pagination['total_pages'], $pagination['current_page'] + 2); $p++): ?>
          <li class="page-item <?= $p === $pagination['current_page'] ? 'active' : '' ?>">
            <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $p])) ?>"><?= $p ?></a>
          </li>
          <?php endfor; ?>
          <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
          <li class="page-item"><a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $pagination['current_page'] + 1])) ?>">›</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
