<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function start_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function login_user(string $username, string $password): array {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT id, username, firstname, lastname, is_admin, password_hash, date_added FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if (!$user) {
        return ['ok' => false, 'error' => 'Invalid credentials'];
    }
    if (!password_verify($password, $user['password_hash'])) {
        return ['ok' => false, 'error' => 'Invalid credentials'];
    }
    start_session();
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'username' => $user['username'],
        'firstname' => $user['firstname'],
        'lastname' => $user['lastname'],
        'is_admin' => (bool)$user['is_admin'],
        'date_added' => $user['date_added'],
    ];
    return ['ok' => true, 'user' => $_SESSION['user']];
}

function logout_user(): void {
    start_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function current_user(): ?array {
    start_session();
    return $_SESSION['user'] ?? null;
}

function require_login_or_redirect(): void {
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin_or_redirect(): void {
    $user = current_user();
    if (!$user || empty($user['is_admin'])) {
        header('Location: index.php');
        exit;
    }
}
