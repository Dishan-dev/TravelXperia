<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // Fetch is_admin status along with other user data
        $s = $pdo->prepare('SELECT id, password_hash, is_admin FROM `user` WHERE username = ? LIMIT 1');
        $s->execute([$username]);
        $user = $s->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            // Store user ID and admin status in the session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['is_admin'] = (bool)$user['is_admin']; // Store as boolean
            header('Location: ../../views/home.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
            // To prevent session fixation, regenerate id
            session_regenerate_id(true);
            $_SESSION['error'] = 'Invalid username or password.';
            header('Location: ../../views/login.php');
            exit;
        }
    } else {
        $_SESSION['error'] = 'Please fill in all fields.';
        header('Location: ../../views/login.php');
        exit;
    }
}
// Redirect if accessed directly
header('Location: ../../views/login.php');
exit;
?>