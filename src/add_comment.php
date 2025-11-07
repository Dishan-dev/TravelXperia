<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['content'] ?? '');
    $post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
    $user_id = current_user_id();

    if (!empty($content) && $post_id > 0 && $user_id) {
        $pdo->beginTransaction();
        try {
            // Insert the comment
            $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)");
            $stmt->execute([$post_id, $user_id, $content]);

            // Update the comments count on the posts table
            $update_stmt = $pdo->prepare("UPDATE posts SET comments_count = comments_count + 1 WHERE id = ?");
            $update_stmt->execute([$post_id]);

            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
            // In a real app, you'd log this error
        }
    }
    // Redirect back to the post page
    header('Location: ../views/post.php?id=' . $post_id);
    exit;
}
?>