<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

/**
 * Auth helpers - adapted to user table columns:
 * id, username, email, password_hash, role, created_at
 */

function is_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}

function current_user_id(): ?int {
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function current_username(): ?string {
    if (!empty($_SESSION['username'])) return $_SESSION['username'];
    $uid = current_user_id();
    if (!$uid) return null;
    global $pdo;
    if (!isset($pdo)) return null;
    $s = $pdo->prepare('SELECT username FROM `user` WHERE id = ? LIMIT 1');
    if ($s->execute([$uid])) {
        $r = $s->fetch(PDO::FETCH_ASSOC);
        if ($r && !empty($r['username'])) {
            $_SESSION['username'] = $r['username'];
            return $r['username'];
        }
    }
    return null;
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: ../views/login.php');
        exit;
    }
}

/**
 * Attempt to log in using username OR email and password.
 * Returns true on success, false otherwise.
 */
function login(string $identifier, string $password): bool {
    global $pdo;
    $s = $pdo->prepare('SELECT id, username, password_hash FROM `user` WHERE username = ? OR email = ? LIMIT 1');
    if (!$s->execute([$identifier, $identifier])) return false;
    $u = $s->fetch(PDO::FETCH_ASSOC);
    if (!$u) return false;
    if (!password_verify($password, $u['password_hash'])) return false;
    $_SESSION['user_id'] = (int)$u['id'];
    $_SESSION['username'] = $u['username'];
    return true;
}

/**
 * Register a new user. Returns new user id or null on failure.
 */
function register(string $username, string $email, string $password): ?int {
    global $pdo;
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $role = 'user';
    $s = $pdo->prepare('INSERT INTO `user` (username, email, password_hash, role, created_at) VALUES (?, ?, ?, ?, NOW())');
    if ($s->execute([$username, $email, $hash, $role])) {
        return (int)$pdo->lastInsertId();
    }
    return null;
}

function logout(): void {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

/**
 * Checks if the current logged-in user is an administrator.
 *
 * @return bool True if the user is an admin, false otherwise.
 */
function is_admin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}