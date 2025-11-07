<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_login();

// Use GET request as it's coming from a link with a JS confirm dialog
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405); // Method Not Allowed
    $_SESSION['error'] = 'Invalid request method.';
    header('Location: ../views/blogs.php');
    exit;
}

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($post_id <= 0) {
    http_response_code(400); // Bad Request
    $_SESSION['error'] = 'Invalid Post ID provided.';
    header('Location: ../views/blogs.php');
    exit;
}

try {
    // Fetch the post to check for ownership and get image paths
    $stmt = $pdo->prepare("SELECT user_id, image, images FROM posts WHERE id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    // 1. Check if the post exists
    if (!$post) {
        http_response_code(404); // Not Found
        $_SESSION['error'] = 'The post you are trying to delete does not exist.';
        header('Location: ../views/blogs.php');
        exit;
    }

    // 2. Check for authorization (owner or admin)
    if (!is_admin() && (int)$post['user_id'] !== current_user_id()) {
        http_response_code(403); // Forbidden
        $_SESSION['error'] = 'You do not have permission to delete this post.';
        header('Location: .../views/post.php?id=' . $post_id);
        exit;
    }

    // 3. Delete associated image files from the server
    $files_to_delete = [];
    if (!empty($post['image'])) {
        $files_to_delete[] = $post['image'];
    }
    if (!empty($post['images'])) {
        $gallery_images = json_decode($post['images'], true);
        if (is_array($gallery_images)) {
            $files_to_delete = array_merge($files_to_delete, $gallery_images);
        }
    }

    foreach ($files_to_delete as $file_path) {
        // Construct the full server path for the file
        $full_path = __DIR__ . '/..' . $file_path;
        if (file_exists($full_path) && is_file($full_path)) {
            @unlink($full_path);
        }
    }

    // 4. Delete the post from the database
    // (Associated comments and likes are deleted automatically due to ON DELETE CASCADE)
    $delete_stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $delete_stmt->execute([$post_id]);

    // 5. Set success message and redirect
    $_SESSION['success'] = 'Post and all associated data deleted successfully.';
    header('Location: ../views/blogs.php');
    exit;

} catch (PDOException $e) {
    // Handle any database errors during the process
    http_response_code(500); // Internal Server Error
    // In a production environment, you would log this error instead of displaying it
    $_SESSION['error'] = 'A database error occurred: ' . $e->getMessage();
    header('Location: ../views/blogs.php');
    exit;
}
?>