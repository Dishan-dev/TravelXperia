<?php
// --- START: Added for Debugging ---
// Force PHP to display errors on the page. Remove this block in a live production environment.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// --- END: Added for Debugging ---

session_start();
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_login();

$userId = current_user_id();
if (!$userId) {
    $_SESSION['error'] = 'Authentication error: User ID not found.';
    header('Location: ../views/new.php');
    exit;
}

// Helper function to translate file upload error codes into readable messages
function file_upload_error_message($error_code) {
    switch ($error_code) {
        case UPLOAD_ERR_INI_SIZE: return 'The uploaded file exceeds the upload_max_filesize directive in php.ini.';
        case UPLOAD_ERR_FORM_SIZE: return 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form.';
        case UPLOAD_ERR_PARTIAL: return 'The uploaded file was only partially uploaded.';
        case UPLOAD_ERR_NO_FILE: return 'No file was uploaded.';
        case UPLOAD_ERR_NO_TMP_DIR: return 'Missing a temporary folder.';
        case UPLOAD_ERR_CANT_WRITE: return 'Failed to write file to disk.';
        case UPLOAD_ERR_EXTENSION: return 'A PHP extension stopped the file upload.';
        default: return 'Unknown upload error.';
    }
}

// Collect inputs
$title = trim($_POST['title'] ?? '');
$subtitle = trim($_POST['subtitle'] ?? '');
$content = trim($_POST['content'] ?? '');
$tags = trim($_POST['tags'] ?? '');
$location = trim($_POST['location'] ?? '');
$read_time = isset($_POST['read_time']) && $_POST['read_time'] !== '' ? (int)$_POST['read_time'] : null;
// NEW: Get coordinates
$latitude = isset($_POST['latitude']) && is_numeric($_POST['latitude']) ? (float)$_POST['latitude'] : null;
$longitude = isset($_POST['longitude']) && is_numeric($_POST['longitude']) ? (float)$_POST['longitude'] : null;

// Store submitted values in session to re-populate the form on error
$_SESSION['old_post'] = $_POST;

// --- Start: Enhanced Validation and Error Handling ---
$errors = [];
if (empty($title)) $errors[] = 'Title is required.';
if (empty($content)) $errors[] = 'Story Content is required.';

// Prepare upload directory and check permissions
$uploadDir = __DIR__ . '/../uploads';
if (!is_dir($uploadDir)) {
    if (!@mkdir($uploadDir, 0775, true)) {
        $errors[] = "Error: Failed to create the upload directory '{$uploadDir}'. Please check server permissions.";
    }
}
if (is_dir($uploadDir) && !is_writable($uploadDir)) {
    $errors[] = "Error: The upload directory '{$uploadDir}' is not writable. Please check server permissions.";
}

// If there are any errors so far, stop and redirect
if (!empty($errors)) {
    $_SESSION['error'] = implode('<br>', $errors);
    header('Location: ../views/new.php');
    exit;
}

// Handle cover image upload with detailed error checking
$coverPath = null;
if (isset($_FILES['cover']) && $_FILES['cover']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['cover']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION) ?: 'jpg';
        $fname = 'cover_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        if (!move_uploaded_file($_FILES['cover']['tmp_name'], $uploadDir . '/' . $fname)) {
            $errors[] = 'Error moving the uploaded cover image.';
        } else {
            $coverPath = '../uploads/' . $fname;
        }
    } else {
        $errors[] = 'Cover Image Error: ' . file_upload_error_message($_FILES['cover']['error']);
    }
}

// Handle additional images upload
$imagesArr = [];
if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
    foreach ($_FILES['images']['name'] as $i => $name) {
        if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
            $ext = pathinfo($name, PATHINFO_EXTENSION) ?: 'jpg';
            $fname = 'img_' . time() . '_' . $i . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $uploadDir . '/' . $fname)) {
                $imagesArr[] = '../uploads/' . $fname;
            } else {
                $errors[] = "Error moving an additional image ('" . htmlspecialchars($name) . "').";
            }
        } elseif ($_FILES['images']['error'][$i] !== UPLOAD_ERR_NO_FILE) {
            $errors[] = "Additional Image Error ('" . htmlspecialchars($name) . "'): " . file_upload_error_message($_FILES['images']['error'][$i]);
        }
    }
}

// If there were any file upload errors, stop and redirect
if (!empty($errors)) {
    $_SESSION['error'] = implode('<br>', $errors);
    header('Location: ../views/new.php');
    exit;
}
// --- End: Enhanced Validation and Error Handling ---

// Prepare data for database insertion
$data = [
    'title' => $title,
    'subtitle' => $subtitle ?: null,
    'content' => $content,
    'image' => $coverPath,
    'images' => !empty($imagesArr) ? json_encode($imagesArr) : null,
    'tags' => $tags ?: null,
    'location' => $location ?: null,
    // NEW: Add coordinates to data
    'latitude' => $latitude,
    'longitude' => $longitude,
    'read_time' => $read_time,
    'user_id' => $userId,
    'published' => 1, // Assuming direct publish
];

// Build SQL query
$columns = implode(', ', array_keys($data));
$placeholders = ':' . implode(', :', array_keys($data));
$sql = "INSERT INTO posts ($columns, created_at) VALUES ($placeholders, NOW())";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    $postId = $pdo->lastInsertId();

    // Success: clear session data and redirect to the new post
    unset($_SESSION['old_post'], $_SESSION['error']);
    header('Location: ../views/post.php?id=' . $postId);
    exit;

} catch (PDOException $e) {
    // --- Catch and display database errors ---
    // In production, you would log this error instead of showing it to the user
    $errorMessage = "Database Error: " . $e->getMessage();
    
    // For debugging, include more details
    $errorMessage .= "<br><br><strong>SQL Query:</strong><br>" . htmlspecialchars($sql);
    $errorMessage .= "<br><br><strong>Data:</strong><br>" . htmlspecialchars(print_r($data, true));

    $_SESSION['error'] = $errorMessage;
    header('Location: ../views/new.php');
    exit;
}
?>