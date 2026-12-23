<?php
declare(strict_types=1);

class Registration
{
    private static function db(): PDO
    {
        return Database::getInstance();
    }

    // ── Allowed statuses ──────────────────────────────────────
    public static function statuses(): array
    {
        return ['New', 'Contacted', 'In Progress', 'Closed', 'Spam'];
    }

    // ── Save a new registration ───────────────────────────────

    public static function create(array $data): array
    {
        $db = static::db();

        // Idempotency guard
        $key = $data['idempotency_key'] ?? '';
        if ($key !== '') {
            $existing = $db->prepare(
                'SELECT id, reference_number FROM registrations WHERE idempotency_key = ? LIMIT 1'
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
                'INSERT INTO registrations
                 (reference_number, full_name, company_name, mobile, email, state, city,
                  address, product, quantity, purchase_type, message, status, idempotency_key)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
            );
            $stmt->execute([
                $ref,
                $data['full_name'],
                $data['company_name'] ?: null,
                $data['mobile'],
                $data['email'],
                $data['state'],
                $data['city'],
                $data['address'],
                $data['product'],
                (int)$data['quantity'],
                ($data['purchase_type'] ?? '') ?: null,
                $data['message'] ?: null,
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

        $countStmt = $db->prepare("SELECT COUNT(*) FROM registrations $where");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $pagination = paginate($total, $perPage, $page);

        $sort = allowed_sort($filters['sort'] ?? 'created_at',
            ['created_at', 'full_name', 'email', 'status', 'product', 'reference_number'], 'created_at');
        $dir  = allowed_direction($filters['dir'] ?? 'desc');

        $stmt = $db->prepare(
            "SELECT id, reference_number, full_name, company_name, mobile, email,
                    state, city, product, quantity, purchase_type, status, archived_at, deleted_at, created_at
             FROM registrations $where
             ORDER BY $sort $dir
             LIMIT ? OFFSET ?"
        );
        $stmt->execute(array_merge($params, [$perPage, $pagination['offset']]));

        return ['data' => $stmt->fetchAll(), 'pagination' => $pagination];
    }

    // ── Single record ─────────────────────────────────────────

    public static function find(int $id): ?array
    {
        $stmt = static::db()->prepare('SELECT * FROM registrations WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    // ── Notes ─────────────────────────────────────────────────

    public static function notes(int $registrationId): array
    {
        $stmt = static::db()->prepare(
            'SELECT rn.*, a.name AS admin_name
             FROM registration_notes rn
             JOIN admins a ON a.id = rn.admin_id
             WHERE rn.registration_id = ?
             ORDER BY rn.created_at ASC'
        );
        $stmt->execute([$registrationId]);
        return $stmt->fetchAll();
    }

    public static function addNote(int $registrationId, int $adminId, string $note): void
    {
        static::db()->prepare(
            'INSERT INTO registration_notes (registration_id, admin_id, note) VALUES (?,?,?)'
        )->execute([$registrationId, $adminId, trim($note)]);
    }

    // ── Status update ─────────────────────────────────────────

    public static function updateStatus(int $id, string $status): void
    {
        if (!in_array($status, static::statuses(), true)) {
            throw new \InvalidArgumentException("Invalid status: $status");
        }
        static::db()->prepare('UPDATE registrations SET status = ? WHERE id = ?')
                    ->execute([$status, $id]);
    }

    // ── Archive ───────────────────────────────────────────────

    public static function archive(int $id): void
    {
        static::db()->prepare('UPDATE registrations SET archived_at = NOW() WHERE id = ?')
                    ->execute([$id]);
    }

    public static function unarchive(int $id): void
    {
        static::db()->prepare('UPDATE registrations SET archived_at = NULL WHERE id = ?')
                    ->execute([$id]);
    }

    // ── Soft delete ───────────────────────────────────────────

    public static function softDelete(int $id): void
    {
        static::db()->prepare('UPDATE registrations SET deleted_at = NOW() WHERE id = ?')
                    ->execute([$id]);
    }

    public static function restore(int $id): void
    {
        static::db()->prepare('UPDATE registrations SET deleted_at = NULL WHERE id = ?')
                    ->execute([$id]);
    }

    // ── CSV export ────────────────────────────────────────────
    // Caller must call csv_send_headers() before calling this.

    public static function exportCsv(array $filters = []): void
    {
        $db = static::db();
        [$where, $params] = static::buildWhereClause($filters);

        $stmt = $db->prepare(
            "SELECT reference_number, full_name, company_name, mobile, email, state, city,
                    address, product, quantity, purchase_type, message, status, created_at
             FROM registrations $where ORDER BY created_at DESC"
        );
        $stmt->execute($params);

        $headers = ['Ref No', 'Full Name', 'Company', 'Mobile', 'Email', 'State', 'City',
                    'Address', 'Product', 'Quantity', 'Purchase Type', 'Message', 'Status', 'Date'];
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
            $ref    = generate_reference('REG');
            $exists = $db->prepare('SELECT 1 FROM registrations WHERE reference_number = ?');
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

        if (!empty($filters['search'])) {
            $s = '%' . $filters['search'] . '%';
            $conditions[] = '(full_name LIKE ? OR email LIKE ? OR mobile LIKE ? OR company_name LIKE ? OR reference_number LIKE ?)';
            array_push($params, $s, $s, $s, $s, $s);
        }

        if (!empty($filters['status'])) {
            $conditions[] = 'status = ?';
            $params[]     = $filters['status'];
        }

        if (!empty($filters['product'])) {
            $conditions[] = 'product = ?';
            $params[]     = $filters['product'];
        }

        if (!empty($filters['purchase_type'])) {
            $conditions[] = 'purchase_type = ?';
            $params[]     = $filters['purchase_type'];
        }

        if (!empty($filters['state'])) {
            $conditions[] = 'state LIKE ?';
            $params[]     = '%' . $filters['state'] . '%';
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
