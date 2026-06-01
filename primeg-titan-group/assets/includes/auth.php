<?php
declare(strict_types=1);

require_once __DIR__ . '/../database/config.php';
require_once __DIR__ . '/security.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_admin(): bool {
    return !empty($_SESSION['admin_user']);
}

function ensure_authenticated(): void {
    if (!current_user()) {
        header('Location: /primeg-titan-group/login.php');
        exit;
    }
}

function ensure_admin(): void {
    if (!is_admin()) {
        header('Location: /primeg-titan-group/admin/dashboard.php');
        exit;
    }
}

function bb_login_user(array $user, bool $remember=false): void {
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'full_name' => $user['full_name'],
        'email' => $user['email'],
        'phone' => $user['phone'],
        'email_verified' => (int)$user['email_verified'],
        'is_active' => (int)$user['is_active'],
    ];
}

function bb_login_admin(array $admin): void {
    $_SESSION['admin_user'] = [
        'id' => (int)$admin['id'],
        'full_name' => $admin['full_name'],
        'email' => $admin['email'],
        'is_active' => (int)$admin['is_active'],
    ];
}

function bb_logout(): void {
    if (isset($_COOKIE['bb_rem'])) {
        setcookie('bb_rem', '', time()-3600, '/');
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time()-42000,
            $params['path'], $params['domain'], $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

function bb_set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type'=>$type,'message'=>$message];
}

function bb_get_flash(): ?array {
    if (empty($_SESSION['flash'])) return null;
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}

// Remember-me (selector/validator)
function bb_store_remember_me(int $userId): void {
    $selector = bin2hex(random_bytes(12));
    $validator = bin2hex(random_bytes(24));
    $validatorHash = hash('sha256', $validator);

    $pdo = db();
    $stmt = $pdo->prepare('UPDATE users SET remember_token_selector=?, remember_token_validator_hash=? WHERE id=?');
    $stmt->execute([$selector,$validatorHash,$userId]);

    setcookie('bb_rem', $selector . ':' . $validator, [
        'expires' => time() + 60*60*24*30,
        'path' => '/',
        'httponly' => true,
        'secure' => false,
        'samesite' => 'Lax'
    ]);
}

function bb_try_auto_login_from_remember(): void {
    if (current_user()) return;
    if (empty($_COOKIE['bb_rem'])) return;

    $parts = explode(':', $_COOKIE['bb_rem'], 2);
    if (count($parts) !== 2) return;
    [$selector, $validator] = $parts;
    if (!$selector || !$validator) return;

    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE remember_token_selector=? AND is_active=1 LIMIT 1');
    $stmt->execute([$selector]);
    $user = $stmt->fetch();
    if (!$user) return;

    $validatorHash = hash('sha256', $validator);
    if (!hash_equals($user['remember_token_validator_hash'], $validatorHash)) return;

    bb_login_user($user);
}

// Call at include-time (public pages)
bb_try_auto_login_from_remember();

