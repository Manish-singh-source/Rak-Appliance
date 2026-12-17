<?php
declare(strict_types=1);

class Auth
{
    private PDO $pdo;

    // Cookie settings
    private const REMEMBER_COOKIE = 'rak_admin_remember';
    private const REMEMBER_DAYS   = 30;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    // â”€â”€ Login â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    public function attempt(string $email, string $password, bool $remember = false): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, email, password, status FROM admins WHERE email = ? LIMIT 1'
        );
        $stmt->execute([strtolower(trim($email))]);
        $admin = $stmt->fetch();

        if (!$admin || $admin['status'] !== 'active') {
            return false;
        }

        if (!password_verify($password, $admin['password'])) {
            return false;
        }

        // Update last login
        $this->pdo->prepare(
            'UPDATE admins SET last_login_at = NOW() WHERE id = ?'
        )->execute([$admin['id']]);

        // Regenerate session ID to prevent fixation
        session_regenerate_id(true);

        $_SESSION['admin_id']    = $admin['id'];
        $_SESSION['admin_name']  = $admin['name'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_login_time'] = time();

        if ($remember) {
            $this->setRememberToken((int) $admin['id']);
        }

        return true;
    }

    // â”€â”€ Check if logged in â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    public function check(): bool
    {
        if (!empty($_SESSION['admin_id'])) {
            // Session timeout: 2 hours of inactivity
            if (isset($_SESSION['admin_login_time'])) {
                if (time() - $_SESSION['admin_login_time'] > 7200) {
                    $this->logout();
                    return false;
                }
                $_SESSION['admin_login_time'] = time();
            }
            return true;
        }

        // Try remember-me cookie
        return $this->checkRememberToken();
    }

    public function id(): ?int
    {
        return isset($_SESSION['admin_id']) ? (int) $_SESSION['admin_id'] : null;
    }

    public function name(): string
    {
        return $_SESSION['admin_name'] ?? '';
    }

    public function email(): string
    {
        return $_SESSION['admin_email'] ?? '';
    }

    // â”€â”€ Logout â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    public function logout(): void
    {
        $adminId = $this->id();
        if ($adminId) {
            $this->deleteRememberToken($adminId);
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }

        $this->clearRememberCookie();
        session_destroy();
    }

    // â”€â”€ Remember-me â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    private function setRememberToken(int $adminId): void
    {
        // selector = 12 random bytes base64url, token = 24 random bytes
        $selector  = rtrim(base64_encode(random_bytes(12)), '=');
        $rawToken  = random_bytes(24);
        $tokenHash = hash('sha256', $rawToken);

        $expires = new DateTimeImmutable('+' . self::REMEMBER_DAYS . ' days');

        // Remove old tokens for this admin
        $this->pdo->prepare(
            'DELETE FROM admin_remember_tokens WHERE admin_id = ?'
        )->execute([$adminId]);

        $this->pdo->prepare(
            'INSERT INTO admin_remember_tokens (admin_id, selector, token_hash, expires_at)
             VALUES (?, ?, ?, ?)'
        )->execute([$adminId, $selector, $tokenHash, $expires->format('Y-m-d H:i:s')]);

        $cookieValue = $selector . ':' . base64_encode($rawToken);
        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';

        setcookie(
            self::REMEMBER_COOKIE,
            $cookieValue,
            [
                'expires'  => $expires->getTimestamp(),
                'path'     => '/',
                'domain'   => '',
                'secure'   => $secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ]
        );
    }

    private function checkRememberToken(): bool
    {
        $cookie = $_COOKIE[self::REMEMBER_COOKIE] ?? '';
        if ($cookie === '') {
            return false;
        }

        $parts = explode(':', $cookie, 2);
        if (count($parts) !== 2) {
            $this->clearRememberCookie();
            return false;
        }

        [$selector, $rawTokenB64] = $parts;
        $rawToken = base64_decode($rawTokenB64, true);
        if ($rawToken === false) {
            $this->clearRememberCookie();
            return false;
        }

        $stmt = $this->pdo->prepare(
            'SELECT rt.*, a.name, a.email, a.status
             FROM admin_remember_tokens rt
             JOIN admins a ON a.id = rt.admin_id
             WHERE rt.selector = ? AND rt.expires_at > NOW()
             LIMIT 1'
        );
        $stmt->execute([$selector]);
        $row = $stmt->fetch();

        if (!$row || $row['status'] !== 'active') {
            $this->clearRememberCookie();
            return false;
        }

        $expectedHash = hash('sha256', $rawToken);
        if (!hash_equals($row['token_hash'], $expectedHash)) {
            // Possible token theft â€” delete all tokens for this admin
            $this->deleteRememberToken((int) $row['admin_id']);
            $this->clearRememberCookie();
            return false;
        }

        // Valid â€” start session
        session_regenerate_id(true);
        $_SESSION['admin_id']         = $row['admin_id'];
        $_SESSION['admin_name']       = $row['name'];
        $_SESSION['admin_email']      = $row['email'];
        $_SESSION['admin_login_time'] = time();

        // Rotate the token (rolling window)
        $this->pdo->prepare(
            'DELETE FROM admin_remember_tokens WHERE selector = ?'
        )->execute([$selector]);
        $this->setRememberToken((int) $row['admin_id']);

        $this->pdo->prepare(
            'UPDATE admins SET last_login_at = NOW() WHERE id = ?'
        )->execute([$row['admin_id']]);

        return true;
    }

    private function deleteRememberToken(int $adminId): void
    {
        $this->pdo->prepare(
            'DELETE FROM admin_remember_tokens WHERE admin_id = ?'
        )->execute([$adminId]);
    }

    private function clearRememberCookie(): void
    {
        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
        setcookie(self::REMEMBER_COOKIE, '', [
            'expires'  => time() - 86400,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    // â”€â”€ Password reset â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    public function createPasswordResetToken(string $email): ?string
    {
        $stmt = $this->pdo->prepare(
            'SELECT id FROM admins WHERE email = ? AND status = ? LIMIT 1'
        );
        $stmt->execute([strtolower(trim($email)), 'active']);
        $admin = $stmt->fetch();

        if (!$admin) {
            return null;
        }

        // Invalidate previous tokens
        $this->pdo->prepare(
            'DELETE FROM admin_password_resets WHERE admin_id = ?'
        )->execute([$admin['id']]);

        $rawToken  = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);
        $expires   = (new DateTimeImmutable('+1 hour'))->format('Y-m-d H:i:s');

        $this->pdo->prepare(
            'INSERT INTO admin_password_resets (admin_id, token_hash, expires_at)
             VALUES (?, ?, ?)'
        )->execute([$admin['id'], $tokenHash, $expires]);

        return $rawToken; // return plain token to be sent via email
    }

    public function verifyResetToken(string $token): ?array
    {
        $tokenHash = hash('sha256', $token);

        $stmt = $this->pdo->prepare(
            'SELECT pr.*, a.email, a.name
             FROM admin_password_resets pr
             JOIN admins a ON a.id = pr.admin_id
             WHERE pr.token_hash = ?
               AND pr.expires_at > NOW()
               AND pr.used_at IS NULL
             LIMIT 1'
        );
        $stmt->execute([$tokenHash]);
        return $stmt->fetch() ?: null;
    }

    public function resetPassword(string $token, string $newPassword): bool
    {
        $record = $this->verifyResetToken($token);
        if (!$record) {
            return false;
        }

        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);

        $this->pdo->beginTransaction();
        try {
            $this->pdo->prepare(
                'UPDATE admins SET password = ? WHERE id = ?'
            )->execute([$hash, $record['admin_id']]);

            $this->pdo->prepare(
                'UPDATE admin_password_resets SET used_at = NOW() WHERE id = ?'
            )->execute([$record['id']]);

            // Invalidate all remember tokens on password change
            $this->deleteRememberToken((int) $record['admin_id']);

            $this->pdo->commit();
            return true;
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // â”€â”€ Profile update â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    public function updateProfile(int $adminId, string $name, string $email): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE admins SET name = ?, email = ? WHERE id = ?'
        );
        $stmt->execute([trim($name), strtolower(trim($email)), $adminId]);
        // Refresh session
        $_SESSION['admin_name']  = trim($name);
        $_SESSION['admin_email'] = strtolower(trim($email));
        return true;
    }

    public function changePassword(int $adminId, string $currentPassword, string $newPassword): bool
    {
        $stmt = $this->pdo->prepare('SELECT password FROM admins WHERE id = ? LIMIT 1');
        $stmt->execute([$adminId]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($currentPassword, $row['password'])) {
            throw new \InvalidArgumentException('Current password is incorrect.');
        }

        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->pdo->prepare('UPDATE admins SET password = ? WHERE id = ?')
                  ->execute([$hash, $adminId]);

        $this->deleteRememberToken($adminId);
        return true;
    }

    public function findById(int $adminId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, name, email, status, last_login_at, created_at FROM admins WHERE id = ? LIMIT 1');
        $stmt->execute([$adminId]);
        return $stmt->fetch() ?: null;
    }

    // â”€â”€ Static factory used by admin pages â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    public static function instance(): static
    {
        static $obj = null;
        if ($obj === null) {
            $obj = new static();
        }
        return $obj;
    }
}
