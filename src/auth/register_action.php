<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate input
    if (empty($username) || empty($password) || empty($email)) {
        $_SESSION['error'] = 'All fields are required.';
        header('Location: ../../views/register.php');
        exit;
    }

    // Check if the username or email already exists
    $stmt = $pdo->prepare('SELECT * FROM `user` WHERE username = ? OR email = ?');
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = 'Username or email already exists.';
        header('Location: ../../views/register.php');
        exit;
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert the new user into the database
    $stmt = $pdo->prepare('INSERT INTO `user` (username, email, password_hash) VALUES (?, ?, ?)');
    if ($stmt->execute([$username, $email, $hashedPassword])) {
        $_SESSION['success'] = 'Registration successful. You can now log in.';
        header('Location: ../../views/login.php');
        exit;
    } else {
        $_SESSION['error'] = 'Registration failed. Please try again.';
        header('Location: ../../views/register.php');
        exit;
    }
}
?>