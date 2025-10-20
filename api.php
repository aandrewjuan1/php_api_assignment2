<?php
declare(strict_types=1);

header('Content-Type: application/json');

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? $_POST['action'] ?? '';

function json_response($data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function ensure_post(): void {
    global $method;
    if ($method !== 'POST') {
        json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
    }
}

switch ($action) {
    case 'login':
        ensure_post();
        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        if ($username === '' || $password === '') {
            json_response(['ok' => false, 'error' => 'Missing credentials'], 400);
        }
        $result = login_user($username, $password);
        if (!$result['ok']) {
            json_response($result, 401);
        }
        json_response(['ok' => true, 'user' => $result['user']]);
        break;

    case 'logout':
        ensure_post();
        logout_user();
        json_response(['ok' => true]);
        break;

    case 'register':
        ensure_post();
        $username = trim($_POST['username'] ?? '');
        $firstname = trim($_POST['firstname'] ?? '');
        $lastname = trim($_POST['lastname'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['confirm'] ?? '');

        if ($username === '' || $firstname === '' || $lastname === '' || $password === '' || $confirm === '') {
            json_response(['ok' => false, 'error' => 'All fields are required'], 400);
        }
        if (strlen($password) < 8) {
            json_response(['ok' => false, 'error' => 'Password must be at least 8 characters'], 400);
        }
        if ($password !== $confirm) {
            json_response(['ok' => false, 'error' => 'Passwords do not match'], 400);
        }
        $pdo = get_pdo();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            json_response(['ok' => false, 'error' => 'Username already exists'], 409);
        }
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $ins = $pdo->prepare('INSERT INTO users (username, firstname, lastname, is_admin, password_hash) VALUES (?, ?, ?, 0, ?)');
        $ins->execute([$username, $firstname, $lastname, $hash]);
        json_response(['ok' => true]);
        break;

    case 'validate_username':
        $username = trim($_GET['username'] ?? $_POST['username'] ?? '');
        if ($username === '') {
            json_response(['ok' => false, 'error' => 'Username required'], 400);
        }
        $pdo = get_pdo();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $exists = (bool)$stmt->fetch();
        json_response(['ok' => true, 'exists' => $exists]);
        break;

    case 'me':
        $user = current_user();
        json_response(['ok' => true, 'user' => $user]);
        break;

    case 'users_list':
        $user = current_user();
        if (!$user || empty($user['is_admin'])) {
            json_response(['ok' => false, 'error' => 'Unauthorized'], 403);
        }
        $q = trim($_GET['q'] ?? '');
        $pdo = get_pdo();
        if ($q !== '') {
            $like = '%' . $q . '%';
            $stmt = $pdo->prepare('SELECT id, username, firstname, lastname, is_admin, date_added FROM users WHERE username LIKE ? OR firstname LIKE ? OR lastname LIKE ? ORDER BY date_added DESC');
            $stmt->execute([$like, $like, $like]);
        } else {
            $stmt = $pdo->query('SELECT id, username, firstname, lastname, is_admin, date_added FROM users ORDER BY date_added DESC');
        }
        $rows = $stmt->fetchAll();
        json_response(['ok' => true, 'users' => $rows]);
        break;

    case 'add_user':
        ensure_post();
        $user = current_user();
        if (!$user || empty($user['is_admin'])) {
            json_response(['ok' => false, 'error' => 'Unauthorized'], 403);
        }
        $username = trim($_POST['username'] ?? '');
        $firstname = trim($_POST['firstname'] ?? '');
        $lastname = trim($_POST['lastname'] ?? '');
        $is_admin = isset($_POST['is_admin']) && (($_POST['is_admin'] === '1') || ($_POST['is_admin'] === 'true')) ? 1 : 0;
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['confirm'] ?? '');
        if ($username === '' || $firstname === '' || $lastname === '' || $password === '' || $confirm === '') {
            json_response(['ok' => false, 'error' => 'All fields are required'], 400);
        }
        if (strlen($password) < 8) {
            json_response(['ok' => false, 'error' => 'Password must be at least 8 characters'], 400);
        }
        if ($password !== $confirm) {
            json_response(['ok' => false, 'error' => 'Passwords do not match'], 400);
        }
        $pdo = get_pdo();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            json_response(['ok' => false, 'error' => 'Username already exists'], 409);
        }
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $ins = $pdo->prepare('INSERT INTO users (username, firstname, lastname, is_admin, password_hash) VALUES (?, ?, ?, ?, ?)');
        $ins->execute([$username, $firstname, $lastname, $is_admin, $hash]);
        json_response(['ok' => true]);
        break;

    default:
        json_response(['ok' => false, 'error' => 'Unknown action'], 400);
}
