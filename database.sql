<?php
// ============================================
// includes/auth.php  –  Session & Auth Helpers
// ============================================

require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['admin_id']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: index.php?page=login');
        exit;
    }
}

// ── Brute-force constants ──────────────────────────────────────────────────
define('LOGIN_MAX_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_SECONDS', 900); // 15 minutes

function getRemainingLockout(): int
{
    $attempts  = $_SESSION['login_attempts']  ?? 0;
    $lockedAt  = $_SESSION['login_locked_at'] ?? 0;

    if ($attempts >= LOGIN_MAX_ATTEMPTS && $lockedAt > 0) {
        $remaining = LOGIN_LOCKOUT_SECONDS - (time() - $lockedAt);
        if ($remaining > 0) {
            return (int) $remaining;
        }
        // Lockout expired — reset
        unset($_SESSION['login_attempts'], $_SESSION['login_locked_at']);
    }
    return 0;
}

function attemptLogin(string $username, string $password): bool
{
    // Check lockout first
    if (getRemainingLockout() > 0) {
        return false;
    }

    try {
        $db   = getDB();
        $stmt = $db->prepare('SELECT id, password FROM admin_users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $row  = $stmt->fetch();

        if ($row && password_verify($password, $row['password'])) {
            // Success — clear any failed-attempt counters
            unset($_SESSION['login_attempts'], $_SESSION['login_locked_at']);
            session_regenerate_id(true);
            $_SESSION['admin_id']   = $row['id'];
            $_SESSION['admin_user'] = $username;
            return true;
        }
    } catch (\PDOException $e) {
        error_log('Login DB error: ' . $e->getMessage());
    }

    // Failed attempt
    $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
    if ($_SESSION['login_attempts'] >= LOGIN_MAX_ATTEMPTS) {
        $_SESSION['login_locked_at'] = time();
    }
    return false;
}

function logoutAdmin(): void
{
    $_SESSION = [];
    session_destroy();
    header('Location: index.php?page=login');
    exit;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        die('Invalid CSRF token.');
    }
}
