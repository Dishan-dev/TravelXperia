<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to like a post.']);
    exit;
}

$post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
$user_id = current_user_id();

if ($post_id > 0 && $user_id) {
    // Check if the user has already liked the post
    $stmt = $pdo->prepare("SELECT id FROM likes WHERE post_id = ? AND user_id = ?");
    $stmt->execute([$post_id, $user_id]);
    $existing_like = $stmt->fetch();

    $pdo->beginTransaction();
    try {
        if ($existing_like) {
            // Unlike the post
            $delete_stmt = $pdo->prepare("DELETE FROM likes WHERE id = ?");
            $delete_stmt->execute([$existing_like['id']]);
            $update_stmt = $pdo->prepare("UPDATE posts SET likes_count = GREATEST(0, likes_count - 1) WHERE id = ?");
            $liked = false;
        } else {
            // Like the post
            $insert_stmt = $pdo->prepare("INSERT INTO likes (post_id, user_id) VALUES (?, ?)");
            $insert_stmt->execute([$post_id, $user_id]);
            $update_stmt = $pdo->prepare("UPDATE posts SET likes_count = likes_count + 1 WHERE id = ?");
            $liked = true;
        }
        $update_stmt->execute([$post_id]);
        $pdo->commit();

        // Get the new like count
        $count_stmt = $pdo->prepare("SELECT likes_count FROM posts WHERE id = ?");
        $count_stmt->execute([$post_id]);
        $new_count = $count_stmt->fetchColumn();

        echo json_encode(['success' => true, 'liked' => $liked, 'likes_count' => $new_count]);

    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'An error occurred.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>