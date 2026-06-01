<?php
declare(strict_types=1);

function bb_csrf_input(): string {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') . '">';
}

function bb_require_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method Not Allowed');
    }
}

function bb_verify_csrf(): void {
    bb_require_post();
    $token = $_POST['csrf_token'] ?? '';
    $session = $_SESSION['csrf_token'] ?? '';
    if (!$token || !hash_equals($session, $token)) {
        http_response_code(419);
        exit('CSRF token validation failed');
    }
}

function bb_e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function bb_validate_email(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function bb_validate_phone(string $phone): bool {
    // Simple international-ish validation
    $phone = trim($phone);
    return (bool)preg_match('/^[0-9\+][0-9\-\s]{6,30}$/', $phone);
}

function bb_slugify(string $s): string {
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/','-',$s);
    $s = trim($s,'-');
    return $s ?: 'post';
}

function bb_require_login(): void {
    if (empty($_SESSION['user'])) {
        header('Location: /primeg-titan-group/login.php');
        exit;
    }
}

function bb_require_admin(): void {
    if (empty($_SESSION['admin_user'])) {
        header('Location: /primeg-titan-group/admin/dashboard.php');
        exit;
    }
}

function bb_json_response(array $data, int $status=200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

