<?php
// Database connection
require_once __DIR__ . '/../config/db.php';

// Fetch posts from the database
function fetch_posts() {
    global $pdo; // Use the global PDO instance
    $stmt = $pdo->prepare('SELECT * FROM posts ORDER BY created_at DESC');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Call the function and return the posts
$posts = fetch_posts();
header('Content-Type: application/json');
echo json_encode($posts);
?>