<?php
declare(strict_types=1);

/**
 * Soft delete support.
 *
 * A deleted record keeps its row; `deleted_at` is set to the time it was
 * deleted, and lists, counts and exports leave it out. Restore clears it.
 *
 * ensureSchema() adds the `deleted_at` column to each table that does not
 * have it yet, so no manual SQL is needed on any server.
 */
class SoftDelete
{
    private const TABLES = ['registrations', 'contact_submissions'];

    public static function ensureSchema(): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;

        $db = Database::getInstance();
        foreach (self::TABLES as $table) {
            $has = $db->query("SHOW COLUMNS FROM `$table` LIKE 'deleted_at'")->fetch();
            if (!$has) {
                $db->exec(
                    "ALTER TABLE `$table`
                     ADD COLUMN `deleted_at` DATETIME NULL AFTER `archived_at`,
                     ADD KEY `idx_{$table}_deleted_at` (`deleted_at`)"
                );
            }
        }
    }
}
