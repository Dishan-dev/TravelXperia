<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_login();

$comment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($comment_id > 0 && is_admin()) {
    // Only admins can use this feature for now
    $stmt = $pdo->prepare("SELECT post_id FROM comments WHERE id = ?");
    $stmt->execute([$comment_id]);
    $comment = $stmt->fetch();

    if ($comment) {
        $post_id = $comment['post_id'];
        $pdo->beginTransaction();
        try {
            // Delete the comment
            $delete_stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
            $delete_stmt->execute([$comment_id]);

            // Decrement the comments count on the post
            $update_stmt = $pdo->prepare("UPDATE posts SET comments_count = GREATEST(0, comments_count - 1) WHERE id = ?");
            $update_stmt->execute([$post_id]);
            
            $pdo->commit();
            header('Location: ../views/post.php?id=' . $post_id);
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
        }
    }
}
// If checks fail, redirect
http_response_code(403);
echo "Forbidden: You do not have permission to perform this action.";
exit;
?>