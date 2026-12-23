<?php
declare(strict_types=1);
require_once __DIR__ . '/../../admin/includes/auth-check.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(base_url('admin/contacts/index.php'));

$ct = ContactSubmission::find($id);
if (!$ct) {
    flash_set('error', 'Message not found.');
    redirect(base_url('admin/contacts/index.php'));
}

ContactSubmission::markRead($id);

$notes       = ContactSubmission::notes($id);
$statuses    = ContactSubmission::statuses();
$flashSuccess= flash_get('success');
$flashError  = flash_get('error');

$adminName = $_SESSION['admin_name'] ?? 'Admin';
$pageTitle = 'Get in Touch: ' . $ct['name'];
require_once __DIR__ . '/../includes/header.php';

function ct_view_badge(string $status): string {
    $map = ['New'=>'badge-new','Contacted'=>'badge-contacted','In Progress'=>'badge-inprogress',
            'Resolved'=>'badge-resolved','Closed'=>'badge-closed','Spam'=>'badge-spam'];
    return 'badge-status ' . ($map[$status] ?? 'badge-closed');
}
?>

<div class="d-flex align-items-center gap-2 mb-4">
  <a href="index.php" class="btn btn-sm btn-outline-secondary">← Back</a>
  <h1 class="page-title mb-0 ms-2">Get in Touch Detail</h1>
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

<?php if (!empty($ct['deleted_at'])): ?>
<div class="alert alert-danger d-flex align-items-center justify-content-between">
  <span>This message was deleted on <?= date('d M Y, H:i', strtotime($ct['deleted_at'])) ?>. It is hidden from the list.</span>
  <form method="post" action="update-status.php" class="ms-3">
    <?= csrf_field() ?>
    <input type="hidden" name="submission_id" value="<?= (int)$ct['id'] ?>">
    <input type="hidden" name="action" value="restore">
    <button type="submit" class="btn btn-sm btn-success">Restore</button>
  </form>
</div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card shadow-sm mb-4">
      <div class="card-header d-flex align-items-center justify-content-between py-3">
        <span class="fw-semibold">Get in Touch Info</span>
        <div class="d-flex align-items-center gap-2">
          <code class="text-muted small"><?= e($ct['reference_number']) ?></code>
          <span class="badge <?= ct_view_badge($ct['status']) ?>"><?= e($ct['status']) ?></span>
        </div>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-sm-6">
            <label class="form-label text-muted small mb-0">Name</label>
            <div class="fw-semibold"><?= e($ct['name']) ?></div>
          </div>
          <div class="col-sm-6">
            <label class="form-label text-muted small mb-0">Source</label>
            <div>Get in Touch</div>
          </div>
          <div class="col-sm-6">
            <label class="form-label text-muted small mb-0">Email</label>
            <div><a href="mailto:<?= e($ct['email']) ?>"><?= e($ct['email']) ?></a></div>
          </div>
          <div class="col-sm-6">
            <label class="form-label text-muted small mb-0">Phone</label>
            <div><?= $ct['phone'] ? '<a href="tel:' . e($ct['phone']) . '">' . e($ct['phone']) . '</a>' : '—' ?></div>
          </div>
          <?php if ($ct['subject']): ?>
          <div class="col-12">
            <label class="form-label text-muted small mb-0">Subject</label>
            <div><?= e($ct['subject']) ?></div>
          </div>
          <?php endif; ?>
          <div class="col-12">
            <label class="form-label text-muted small mb-0">Message</label>
            <div class="p-3 bg-light rounded"><?= nl2br(e($ct['message'])) ?></div>
          </div>
          <div class="col-sm-6">
            <label class="form-label text-muted small mb-0">Submitted</label>
            <div class="text-muted small"><?= date('d M Y, H:i', strtotime($ct['created_at'])) ?></div>
          </div>
          <div class="col-sm-6">
            <label class="form-label text-muted small mb-0">Read</label>
            <div class="text-muted small">
              <?= $ct['read_at'] ? date('d M Y, H:i', strtotime($ct['read_at'])) : '<span class="badge bg-warning text-dark">Unread</span>' ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Notes -->
    <div class="card shadow-sm">
      <div class="card-header py-3"><span class="fw-semibold">Internal Notes</span></div>
      <div class="card-body">
        <?php if (empty($notes)): ?>
        <p class="text-muted small mb-3">No notes yet.</p>
        <?php else: ?>
        <div class="note-timeline mb-4">
          <?php foreach ($notes as $note): ?>
          <div class="note-item">
            <div class="note-meta">
              <span class="fw-semibold"><?= e($note['admin_name']) ?></span>
              <span class="text-muted small ms-2"><?= date('d M Y, H:i', strtotime($note['created_at'])) ?></span>
            </div>
            <div class="note-body"><?= nl2br(e($note['note'])) ?></div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <form method="post" action="add-note.php">
          <?= csrf_field() ?>
          <input type="hidden" name="submission_id" value="<?= (int)$ct['id'] ?>">
          <div class="mb-2">
            <textarea name="note" class="form-control form-control-sm" rows="3"
                      placeholder="Add a note…" required maxlength="2000"></textarea>
          </div>
          <button type="submit" class="btn btn-sm btn-primary">Add Note</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card shadow-sm mb-4">
      <div class="card-header py-3"><span class="fw-semibold">Update Status</span></div>
      <div class="card-body">
        <form method="post" action="update-status.php">
          <?= csrf_field() ?>
          <input type="hidden" name="submission_id" value="<?= (int)$ct['id'] ?>">
          <input type="hidden" name="action" value="status">
          <select name="status" class="form-select form-select-sm mb-2">
            <?php foreach ($statuses as $s): ?>
            <option value="<?= e($s) ?>" <?= $ct['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn btn-sm btn-primary w-100">Update Status</button>
        </form>
      </div>
    </div>

    <div class="card shadow-sm mb-4">
      <div class="card-header py-3"><span class="fw-semibold">Archive</span></div>
      <div class="card-body">
        <?php if ($ct['archived_at']): ?>
        <p class="text-muted small mb-2">Archived on <?= date('d M Y', strtotime($ct['archived_at'])) ?>.</p>
        <form method="post" action="update-status.php">
          <?= csrf_field() ?>
          <input type="hidden" name="submission_id" value="<?= (int)$ct['id'] ?>">
          <input type="hidden" name="action" value="unarchive">
          <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Unarchive</button>
        </form>
        <?php else: ?>
        <form method="post" action="update-status.php" onsubmit="return confirmAction('Archive this message?')">
          <?= csrf_field() ?>
          <input type="hidden" name="submission_id" value="<?= (int)$ct['id'] ?>">
          <input type="hidden" name="action" value="archive">
          <button type="submit" class="btn btn-sm btn-outline-warning w-100">Archive</button>
        </form>
        <?php endif; ?>
      </div>
    </div>

    <!-- Delete -->
    <?php if (empty($ct['deleted_at'])): ?>
    <div class="card shadow-sm mb-4">
      <div class="card-header py-3"><span class="fw-semibold">Delete</span></div>
      <div class="card-body">
        <p class="text-muted small mb-2">Hide this message from all lists. You can restore it later from Deleted.</p>
        <form method="post" action="update-status.php" onsubmit="return confirmAction('Delete this message? You can restore it later from Deleted.')">
          <?= csrf_field() ?>
          <input type="hidden" name="submission_id" value="<?= (int)$ct['id'] ?>">
          <input type="hidden" name="action" value="delete">
          <button type="submit" class="btn btn-sm btn-outline-danger w-100">Delete</button>
        </form>
      </div>
    </div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-header py-3"><span class="fw-semibold">Quick Actions</span></div>
      <div class="card-body d-grid gap-2">
        <a href="mailto:<?= e($ct['email']) ?>?subject=Re: <?= e($ct['subject'] ?: $ct['reference_number']) ?>"
           class="btn btn-sm btn-outline-primary">Reply by Email</a>
        <a href="export.php?ids=<?= (int)$ct['id'] ?>" class="btn btn-sm btn-outline-secondary">Export Record</a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
