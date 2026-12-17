<?php
declare(strict_types=1);

class RateLimit
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    public function check(string $identifier, string $action): bool
    {
        $cfg     = app_config();
        $limits  = $cfg['rate_limit'][$action] ?? ['max' => 10, 'window' => 3600, 'lockout' => 3600];
        $now     = new DateTimeImmutable();

        // Clean up expired records first
        $this->pdo->prepare(
            'DELETE FROM rate_limits WHERE blocked_until IS NOT NULL AND blocked_until < NOW()'
        )->execute();

        $stmt = $this->pdo->prepare(
            'SELECT * FROM rate_limits WHERE identifier = ? AND action = ? LIMIT 1'
        );
        $stmt->execute([$identifier, $action]);
        $row = $stmt->fetch();

        if ($row) {
            // If currently blocked
            if ($row['blocked_until'] !== null) {
                $blockedUntil = new DateTimeImmutable($row['blocked_until']);
                if ($now < $blockedUntil) {
                    return false; // still blocked
                }
                // Lockout expired — reset
                $this->reset($identifier, $action);
                $row = null;
            } else {
                // Check if window has expired
                $windowStart = new DateTimeImmutable($row['first_attempt_at']);
                $windowEnd   = $windowStart->modify('+' . $limits['window'] . ' seconds');

                if ($now > $windowEnd) {
                    // Window expired — reset counter
                    $this->reset($identifier, $action);
                    $row = null;
                } elseif ((int) $row['attempts'] >= $limits['max']) {
                    // Too many attempts within window — apply lockout
                    $blockedUntil = $now->modify('+' . $limits['lockout'] . ' seconds');
                    $this->pdo->prepare(
                        'UPDATE rate_limits SET blocked_until = ? WHERE identifier = ? AND action = ?'
                    )->execute([$blockedUntil->format('Y-m-d H:i:s'), $identifier, $action]);
                    return false;
                }
            }
        }

        // Record this attempt
        if ($row === null || $row === false) {
            $this->pdo->prepare(
                'INSERT INTO rate_limits (identifier, action, attempts, first_attempt_at)
                 VALUES (?, ?, 1, NOW())
                 ON DUPLICATE KEY UPDATE attempts = attempts + 1'
            )->execute([$identifier, $action]);
        } else {
            $this->pdo->prepare(
                'UPDATE rate_limits SET attempts = attempts + 1 WHERE identifier = ? AND action = ?'
            )->execute([$identifier, $action]);
        }

        return true;
    }

    public function isBlocked(string $identifier, string $action): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT blocked_until FROM rate_limits
             WHERE identifier = ? AND action = ? AND blocked_until > NOW()
             LIMIT 1'
        );
        $stmt->execute([$identifier, $action]);
        return $stmt->fetchColumn() !== false;
    }

    public function reset(string $identifier, string $action): void
    {
        $this->pdo->prepare(
            'DELETE FROM rate_limits WHERE identifier = ? AND action = ?'
        )->execute([$identifier, $action]);
    }

    public function remainingSeconds(string $identifier, string $action): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT TIMESTAMPDIFF(SECOND, NOW(), blocked_until) AS secs
             FROM rate_limits WHERE identifier = ? AND action = ? AND blocked_until > NOW()
             LIMIT 1'
        );
        $stmt->execute([$identifier, $action]);
        $row = $stmt->fetch();
        return $row ? max(0, (int) $row['secs']) : 0;
    }
}
