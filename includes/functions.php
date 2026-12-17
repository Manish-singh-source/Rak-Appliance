<?php
declare(strict_types=1);

// ── Output escaping ───────────────────────────────────────────

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ── Redirect (PRG pattern) ────────────────────────────────────

function redirect(string $url): never
{
    if (!headers_sent()) {
        header('Location: ' . $url, true, 303);
    } else {
        echo '<script>location.href=' . json_encode($url) . '</script>';
    }
    exit;
}

// ── Flash messages ────────────────────────────────────────────

function flash_set(string $key, mixed $value): void
{
    $_SESSION['flash'][$key] = $value;
}

function flash_get(string $key, mixed $default = null): mixed
{
    $value = $_SESSION['flash'][$key] ?? $default;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function flash_has(string $key): bool
{
    return isset($_SESSION['flash'][$key]);
}

// ── Reference number generators ──────────────────────────────

function generate_reference(string $prefix): string
{
    return $prefix . '-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
}

// ── Idempotency key ───────────────────────────────────────────

function generate_idempotency_key(): string
{
    return bin2hex(random_bytes(16));
}

// ── IP address ───────────────────────────────────────────────

function get_client_ip(): string
{
    // Trust only REMOTE_ADDR; do not trust X-Forwarded-For from untrusted proxies
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

// ── Pagination helper ─────────────────────────────────────────

function paginate(int $total, int $perPage, int $currentPage): array
{
    $totalPages  = (int) ceil($total / max(1, $perPage));
    $currentPage = max(1, min($currentPage, max(1, $totalPages)));
    $offset      = ($currentPage - 1) * $perPage;

    $from = $total > 0 ? $offset + 1 : 0;
    $to   = min($offset + $perPage, $total);

    return [
        'total'        => $total,
        'per_page'     => $perPage,
        'current_page' => $currentPage,
        'total_pages'  => $totalPages,
        'offset'       => $offset,
        'from'         => $from,
        'to'           => $to,
        'has_prev'     => $currentPage > 1,
        'has_next'     => $currentPage < $totalPages,
    ];
}

// ── Current page from query string ───────────────────────────

function current_page(): int
{
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    return ($page !== false && $page !== null && $page > 0) ? (int) $page : 1;
}

// ── CSV export helpers ────────────────────────────────────────

function csv_cell(mixed $value): string
{
    $str = (string) $value;
    // Prevent formula injection: strip leading =, +, -, @, TAB, CR
    if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
        $str = "'" . $str;
    }
    return '"' . str_replace('"', '""', $str) . '"';
}

function csv_send_headers(string $filename): void
{
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . addslashes($filename) . '"');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    // UTF-8 BOM so Excel opens correctly
    echo "\xEF\xBB\xBF";
}

// ── Date range helper ─────────────────────────────────────────

function date_range_sql(string $column, string $dateFrom, string $dateTo): array
{
    $conditions = [];
    $params     = [];

    $from = trim($dateFrom);
    $to   = trim($dateTo);

    if ($from !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
        $conditions[] = "$column >= ?";
        $params[]     = $from . ' 00:00:00';
    }
    if ($to !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
        $conditions[] = "$column <= ?";
        $params[]     = $to . ' 23:59:59';
    }

    return [$conditions, $params];
}

// ── Allowlist column sort ─────────────────────────────────────

function allowed_sort(string $column, array $allowlist, string $default): string
{
    return in_array($column, $allowlist, true) ? $column : $default;
}

function allowed_direction(string $dir): string
{
    return strtoupper($dir) === 'ASC' ? 'ASC' : 'DESC';
}

// ── Base URL helper ───────────────────────────────────────────

function base_url(string $path = ''): string
{
    static $base = null;
    if ($base === null) {
        $cfg  = require __DIR__ . '/../config/app.php';
        $base = rtrim($cfg['base_url'] ?? '', '/');
    }
    return $base . '/' . ltrim($path, '/');
}

// ── App config loader (cached) ────────────────────────────────

function app_config(): array
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require __DIR__ . '/../config/app.php';
    }
    return $cfg;
}
