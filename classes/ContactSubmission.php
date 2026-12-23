<?php
declare(strict_types=1);

class ContactSubmission
{
    private static function db(): PDO
    {
        return Database::getInstance();
    }

    // ── Allowed statuses ──────────────────────────────────────
    public static function statuses(): array
    {
        return ['New', 'Contacted', 'In Progress', 'Resolved', 'Closed', 'Spam'];
    }

    // ── Allowed sources ───────────────────────────────────────
    public static function sources(): array
    {
        return ['contact_form', 'business_enquiry', 'get_in_touch'];
    }

    // ── Save a new submission ─────────────────────────────────

    public static function create(array $data): array
    {
        $db = static::db();

        // Idempotency guard
        $key = $data['idempotency_key'] ?? '';
        if ($key !== '') {
            $existing = $db->prepare(
                'SELECT id, reference_number FROM contact_submissions WHERE idempotency_key = ? LIMIT 1'
            );
            $existing->execute([$key]);
            $row = $existing->fetch();
            if ($row) {
                return ['id' => (int)$row['id'], 'reference_number' => $row['reference_number']];
            }
        }

        $ref = static::uniqueReference();

        $db->beginTransaction();
        try {
            $stmt = $db->prepare(
                'INSERT INTO contact_submissions
                 (reference_number, name, email, phone, subject, message, source,
                  product_interest, status, idempotency_key)
                 VALUES (?,?,?,?,?,?,?,?,?,?)'
            );
            $stmt->execute([
                $ref,
                $data['name'],
                $data['email'],
                $data['phone'] ?: null,
                $data['subject'] ?: null,
                $data['message'],
                $data['source'],
                $data['product_interest'] ?: null,
                'New',
                $key ?: null,
            ]);
            $id = (int)$db->lastInsertId();
            $db->commit();

            return ['id' => $id, 'reference_number' => $ref];
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    // ── Paginated list ────────────────────────────────────────

    public static function list(array $filters = [], int $page = 1, int $perPage = 20): array
    {
        $db = static::db();
        [$where, $params] = static::buildWhereClause($filters);

        $countStmt = $db->prepare("SELECT COUNT(*) FROM contact_submissions $where");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $pagination = paginate($total, $perPage, $page);

        $sort = allowed_sort($filters['sort'] ?? 'created_at',
            ['created_at', 'name', 'email', 'status', 'source', 'reference_number'], 'created_at');
        $dir  = allowed_direction($filters['dir'] ?? 'desc');

        $stmt = $db->prepare(
            "SELECT id, reference_number, name, email, phone, subject, source,
                    product_interest, status, read_at, archived_at, deleted_at, created_at
             FROM contact_submissions $where
             ORDER BY $sort $dir
             LIMIT ? OFFSET ?"
        );
        $stmt->execute(array_merge($params, [$perPage, $pagination['offset']]));

        return ['data' => $stmt->fetchAll(), 'pagination' => $pagination];
    }

    // ── Single record ─────────────────────────────────────────

    public static function find(int $id): ?array
    {
        $stmt = static::db()->prepare('SELECT * FROM contact_submissions WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    // ── Mark as read ──────────────────────────────────────────

    public static function markRead(int $id): void
    {
        static::db()->prepare(
            'UPDATE contact_submissions SET read_at = NOW() WHERE id = ? AND read_at IS NULL'
        )->execute([$id]);
    }

    // ── Notes ─────────────────────────────────────────────────

    public static function notes(int $submissionId): array
    {
        $stmt = static::db()->prepare(
            'SELECT cn.*, a.name AS admin_name
             FROM contact_notes cn
             JOIN admins a ON a.id = cn.admin_id
             WHERE cn.contact_submission_id = ?
             ORDER BY cn.created_at ASC'
        );
        $stmt->execute([$submissionId]);
        return $stmt->fetchAll();
    }

    public static function addNote(int $submissionId, int $adminId, string $note): void
    {
        static::db()->prepare(
            'INSERT INTO contact_notes (contact_submission_id, admin_id, note) VALUES (?,?,?)'
        )->execute([$submissionId, $adminId, trim($note)]);
    }

    // ── Status update ─────────────────────────────────────────

    public static function updateStatus(int $id, string $status): void
    {
        if (!in_array($status, static::statuses(), true)) {
            throw new \InvalidArgumentException("Invalid status: $status");
        }
        static::db()->prepare('UPDATE contact_submissions SET status = ? WHERE id = ?')
                    ->execute([$status, $id]);
    }

    // ── Archive ───────────────────────────────────────────────

    public static function archive(int $id): void
    {
        static::db()->prepare('UPDATE contact_submissions SET archived_at = NOW() WHERE id = ?')
                    ->execute([$id]);
    }

    public static function unarchive(int $id): void
    {
        static::db()->prepare('UPDATE contact_submissions SET archived_at = NULL WHERE id = ?')
                    ->execute([$id]);
    }

    // ── Soft delete ───────────────────────────────────────────

    public static function softDelete(int $id): void
    {
        static::db()->prepare('UPDATE contact_submissions SET deleted_at = NOW() WHERE id = ?')
                    ->execute([$id]);
    }

    public static function restore(int $id): void
    {
        static::db()->prepare('UPDATE contact_submissions SET deleted_at = NULL WHERE id = ?')
                    ->execute([$id]);
    }

    // ── CSV export ────────────────────────────────────────────
    // Caller must call csv_send_headers() before calling this.

    public static function exportCsv(array $filters = []): void
    {
        $db = static::db();
        [$where, $params] = static::buildWhereClause($filters);

        $stmt = $db->prepare(
            "SELECT reference_number, name, email, phone, subject, message,
                    source, product_interest, status, created_at
             FROM contact_submissions $where ORDER BY created_at DESC"
        );
        $stmt->execute($params);

        $headers = ['Ref No', 'Name', 'Email', 'Phone', 'Subject', 'Message',
                    'Source', 'Product Interest', 'Status', 'Date'];
        echo implode(',', array_map('csv_cell', $headers)) . "\r\n";

        while ($row = $stmt->fetch()) {
            echo implode(',', array_map('csv_cell', $row)) . "\r\n";
        }
    }

    // ── Helpers ───────────────────────────────────────────────

    private static function uniqueReference(): string
    {
        $db = static::db();
        do {
            $ref    = generate_reference('ENQ');
            $exists = $db->prepare('SELECT 1 FROM contact_submissions WHERE reference_number = ?');
            $exists->execute([$ref]);
        } while ($exists->fetchColumn());
        return $ref;
    }

    private static function buildWhereClause(array $filters): array
    {
        $conditions = [];
        $params     = [];

        // Deleted records only appear in the "Deleted" view
        if (!empty($filters['deleted'])) {
            $conditions[] = 'deleted_at IS NOT NULL';
        } else {
            $conditions[] = 'deleted_at IS NULL';
            if (empty($filters['include_archived'])) {
                $conditions[] = 'archived_at IS NULL';
            }
        }
        if (!empty($filters['ids'])) {
            $placeholders = implode(',', array_fill(0, count($filters['ids']), '?'));
            $conditions[] = "id IN ($placeholders)";
            $params = array_merge($params, array_map('intval', $filters['ids']));
        }

        if (!empty($filters['source'])) {
            $conditions[] = 'source = ?';
            $params[]     = $filters['source'];
        }

        if (!empty($filters['sources']) && is_array($filters['sources'])) {
            $phs = implode(',', array_fill(0, count($filters['sources']), '?'));
            $conditions[] = "source IN ($phs)";
            $params = array_merge($params, $filters['sources']);
        }

        if (!empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $conditions[] = '(name LIKE ? OR email LIKE ? OR phone LIKE ? OR subject LIKE ? OR reference_number LIKE ?)';
            array_push($params, $s, $s, $s, $s, $s);
        }

        if (!empty($filters['status'])) {
            $conditions[] = 'status = ?';
            $params[]     = $filters['status'];
        }

        if (!empty($filters['unread_only'])) {
            $conditions[] = 'read_at IS NULL';
        }

        if (!empty($filters['date_from']) || !empty($filters['date_to'])) {
            [$dc, $dp] = date_range_sql('created_at', $filters['date_from'] ?? '', $filters['date_to'] ?? '');
            $conditions = array_merge($conditions, $dc);
            $params     = array_merge($params, $dp);
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return [$where, $params];
    }
}
