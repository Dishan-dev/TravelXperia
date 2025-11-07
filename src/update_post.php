<?php
session_start();
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_login();

// --- 1. VALIDATE POST ID AND OWNERSHIP ---
$postId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($postId <= 0) {
    http_response_code(400); exit('Invalid Post ID.');
}

$stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ? LIMIT 1');
$stmt->execute([$postId]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post || (int)$post['user_id'] !== current_user_id()) {
    http_response_code(403); exit('Forbidden: You do not have permission to edit this post.');
}

// --- 2. COLLECT AND VALIDATE FORM DATA ---
$title = trim($_POST['title'] ?? '');
$subtitle = trim($_POST['subtitle'] ?? '');
$content = trim($_POST['content'] ?? '');
$tags = trim($_POST['tags'] ?? '');
$location = trim($_POST['location'] ?? '');
$read_time = isset($_POST['read_time']) && $_POST['read_time'] !== '' ? (int)$_POST['read_time'] : null;

$_SESSION['old_post'] = $_POST; // Save for re-populating form on error

if (empty($title) || empty($content)) {
    $_SESSION['error'] = 'Title and Content fields cannot be empty.';
    header('Location: ../views/edit.php?id=' . $postId);
    exit;
}

// --- 3. HANDLE IMAGE REMOVAL ---
$remove_images = $_POST['remove_images'] ?? [];
$current_cover = $post['image'];
$current_gallery = !empty($post['images']) ? json_decode($post['images'], true) : [];

foreach ($remove_images as $img_path) {
    // Construct the full server path for the file
    $file_to_delete = __DIR__ . '/..' . $img_path;
    if (file_exists($file_to_delete)) {
        @unlink($file_to_delete);
    }
    // Remove from our current state variables
    if ($img_path === $current_cover) {
        $current_cover = null;
    }
    $current_gallery = array_diff($current_gallery, [$img_path]);
}

// --- 4. HANDLE NEW IMAGE UPLOADS ---
$uploadDir = __DIR__ . '/../uploads';
if (!is_dir($uploadDir)) @mkdir($uploadDir, 0775, true);

// New Cover Image
if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
    // Delete old cover if it exists
    if ($current_cover && file_exists(__DIR__ . '/..' . $current_cover)) {
        @unlink(__DIR__ . '/..' . $current_cover);
    }
    // Upload new one
    $ext = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION) ?: 'jpg';
    $fname = 'cover_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    if (move_uploaded_file($_FILES['cover']['tmp_name'], $uploadDir . '/' . $fname)) {
        $current_cover = '../uploads/' . $fname;
    }
}

// New Additional Images
if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
    foreach ($_FILES['images']['name'] as $i => $name) {
        if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
            $ext = pathinfo($name, PATHINFO_EXTENSION) ?: 'jpg';
            $fname = 'img_' . time() . '_' . $i . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $uploadDir . '/' . $fname)) {
                $current_gallery[] = '../uploads/' . $fname;
            }
        }
    }
}

// --- 5. UPDATE THE DATABASE ---
$sql = "UPDATE posts SET 
            title = :title, 
            subtitle = :subtitle, 
            content = :content, 
            tags = :tags, 
            location = :location, 
            read_time = :read_time, 
            image = :image, 
            images = :images, 
            updated_at = NOW() 
        WHERE id = :id";

$params = [
    ':title' => $title,
    ':subtitle' => $subtitle,
    ':content' => $content,
    ':tags' => $tags,
    ':location' => $location,
    ':read_time' => $read_time,
    ':image' => $current_cover,
    ':images' => !empty($current_gallery) ? json_encode(array_values($current_gallery)) : null,
    ':id' => $postId
];

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    // Success: clear session data and redirect
    unset($_SESSION['old_post'], $_SESSION['error']);
    header('Location: ../views/post.php?id=' . $postId);
    exit;

} catch (PDOException $e) {
    $_SESSION['error'] = "Database Error: " . $e->getMessage();
    header('Location: ../views/edit.php?id=' . $postId);
    exit;
}
?>