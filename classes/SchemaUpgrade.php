<?php
declare(strict_types=1);

/**
 * Brings an existing database up to date with the code, so no manual SQL is
 * needed on any server. Each step checks first and only changes what is missing.
 *
 * - Soft delete: adds `deleted_at` to registrations and contact_submissions.
 *   A deleted record keeps its row; lists, counts and exports leave it out.
 * - Purchase Type is no longer asked on the OEM enquiry form, so
 *   registrations.purchase_type is made optional (NULL allowed).
 */
class SchemaUpgrade
{
    public static function run(): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;

        $db = Database::getInstance();

        foreach (['registrations', 'contact_submissions'] as $table) {
            if (!$db->query("SHOW COLUMNS FROM `$table` LIKE 'deleted_at'")->fetch()) {
                $db->exec(
                    "ALTER TABLE `$table`
                     ADD COLUMN `deleted_at` DATETIME NULL AFTER `archived_at`,
                     ADD KEY `idx_{$table}_deleted_at` (`deleted_at`)"
                );
            }
        }

        $col = $db->query("SHOW COLUMNS FROM `registrations` LIKE 'purchase_type'")->fetch();
        if ($col && strtoupper((string)$col['Null']) === 'NO') {
            $db->exec(
                "ALTER TABLE `registrations`
                 MODIFY `purchase_type` ENUM('Personal','Wholesale','Retail') NULL DEFAULT NULL"
            );
        }
    }
}
