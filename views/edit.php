<?php
require_once __DIR__ . '/../config/header.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';

// 1. Authentication and Authorization
require_login();
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($post_id <= 0) {
    http_response_code(404);
    echo '<div class="text-white text-center p-20">Error: Post ID is missing or invalid.</div>';
    exit;
}

// 2. Fetch Post Data and Check Ownership
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    http_response_code(404);
    echo '<div class="text-white text-center p-20"><h2>Story Not Found</h2></div>';
    exit;
}

if ((int)$post['user_id'] !== current_user_id()) {
    http_response_code(403);
    echo '<div class="text-white text-center p-20"><h2>Forbidden</h2><p>You do not have permission to edit this story.</p></div>';
    exit;
}

// Use session flash data on failed update attempts, otherwise use DB data
$old = $_SESSION['old_post'] ?? $post;
$err = $_SESSION['error'] ?? null;
unset($_SESSION['error'], $_SESSION['old_post']);

$current_images = !empty($post['images']) ? json_decode($post['images'], true) : [];
?>

<!-- Use the same styles and scripts as new.php -->
<link rel="stylesheet" href="https://unpkg.com/easymde/dist/easymde.min.css">
<style>
    main{ background: linear-gradient(135deg, rgba(54, 52, 48, 0.4) 0%, rgba(62, 34, 16, 0.23) 100%),url('../assets/images/bg4.jpg'); background-size: cover; background-position: center; }
    .card-light { background: #ffffff90; border: 1px solid #e5e7eb; backdrop-filter: blur(20px); border-radius: 1rem; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
    .btn-primary { background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%); border: none; color: white; padding: 10px 24px; border-radius: 10px; font-weight: 600; }
    .btn-secondary { background-color: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; padding: 10px 24px; border-radius: 10px; font-weight: 600; }
    .EasyMDEContainer { border-color: #d1d5db; border-radius: 0.5rem; }
    .EasyMDEContainer .CodeMirror { background: #f9fafb; color: #111827; }
    .EasyMDEContainer .editor-toolbar { background: #ffffff; border-bottom-color: #d1d5db; }
    .image-management-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 1rem; }
    .image-management-item { position: relative; }
    .image-management-item img { width: 100%; height: 80px; object-fit: cover; border-radius: 0.5rem; }
    .image-management-item .remove-check { position: absolute; top: -5px; right: -5px; }
</style>

<main class="max-w-full mx-auto py-12 min-h-screen">
  <section class="grid grid-cols-1 lg:grid-cols-3 gap-8 px-4 max-w-7xl mx-auto mt-15">
    <!-- Form Column -->
    <div class="lg:col-span-2">
      <div class="card-light p-6 rounded-2xl">
        <h2 class="text-2xl font-semibold mb-2 text-gray-900">Edit Your Story</h2>
        <p class="text-black text-sm mb-4">Make changes to your travel story below.</p>

        <?php if ($err): ?>
          <div class="p-3 mb-4 rounded-lg bg-red-100 text-red-800 border border-red-200 text-sm"><?= nl2br(htmlspecialchars($err)) ?></div>
        <?php endif; ?>

        <form action="../src/update_post.php" method="POST" enctype="multipart/form-data" class="space-y-4">
          <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
          
          <label class="text-sm font-medium text-gray-700">Title</label>
          <input name="title" required value="<?= htmlspecialchars($old['title'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg bg-gray-100 border border-gray-300">

          <label class="text-sm font-medium text-gray-700">Subtitle</label>
          <input name="subtitle" value="<?= htmlspecialchars($old['subtitle'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg bg-gray-100 border border-gray-300">

          <label class="text-sm font-medium text-gray-700">Location</label>
          <input name="location" value="<?= htmlspecialchars($old['location'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg bg-gray-100 border border-gray-300">

          <div class="flex gap-4">
            <div class="flex-1">
              <label class="text-sm font-medium text-gray-700">Read Time (min)</label>
              <input name="read_time" type="number" min="1" value="<?= htmlspecialchars($old['read_time'] ?? '4') ?>" class="w-full px-3 py-2 rounded-lg bg-gray-100 border border-gray-300">
            </div>
            <div class="flex-1">
              <label class="text-sm font-medium text-gray-700">Tags</label>
              <input name="tags" value="<?= htmlspecialchars($old['tags'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg bg-gray-100 border border-gray-300">
            </div>
          </div>

          <!-- Image Management -->
          <div class="space-y-2 pt-2">
              <label class="text-sm font-medium text-gray-700">Manage Images</label>
              <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                  <p class="text-xs text-gray-600 mb-2">Check the box to remove an existing image upon saving.</p>
                  <div class="image-management-grid">
                      <?php if (!empty($post['image'])): ?>
                      <div class="image-management-item">
                          <img src="<?= htmlspecialchars($post['image']) ?>" alt="Cover Image">
                          <input type="checkbox" name="remove_images[]" value="<?= htmlspecialchars($post['image']) ?>" class="remove-check" title="Remove Cover Image">
                      </div>
                      <?php endif; ?>
                      <?php foreach ($current_images as $img): ?>
                      <div class="image-management-item">
                          <img src="<?= htmlspecialchars($img) ?>" alt="Additional Image">
                          <input type="checkbox" name="remove_images[]" value="<?= htmlspecialchars($img) ?>" class="remove-check" title="Remove Image">
                      </div>
                      <?php endforeach; ?>
                  </div>
              </div>
          </div>

          <label class="text-sm font-medium text-gray-700">Upload New Cover Image</label>
          <input name="cover" type="file" accept="image/*" class="w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-100 file:text-yellow-700 hover:file:bg-yellow-200">

          <label class="text-sm font-medium text-gray-700">Upload New Additional Photos</label>
          <input name="images[]" type="file" accept="image/*" multiple class="w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-100 file:text-yellow-700 hover:file:bg-yellow-200">

          <label class="text-sm font-medium text-gray-700">Story Content</label>
          <textarea name="content" rows="10" style="display:none;"><?= htmlspecialchars($old['content'] ?? '') ?></textarea>

          <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="btn-primary">Update Story</button>
            <a href="post.php?id=<?= (int)$post['id'] ?>" class="btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
    <!-- Preview Column (optional, can be removed for simplicity) -->
    <div class="lg:col-span-1 space-y-6">
        <div class="card-light p-6 rounded-2xl">
            <h4 class="text-lg font-semibold mb-2 text-gray-900">Editing Tips</h4>
            <ul class="text-gray-900 list-disc pl-5 space-y-1">
                <li>To replace the cover image, just upload a new one.</li>
                <li>Check the box on an image to delete it permanently.</li>
                <li>Any new images uploaded will be added to the gallery.</li>
            </ul>
        </div>
    </div>
  </section>
</main>

<script src="https://unpkg.com/easymde/dist/easymde.min.js"></script>
<script>
  // Initialize EasyMDE Editor
  const easyMDE = new EasyMDE({
      element: document.querySelector('[name="content"]'),
      spellChecker: false,
      minHeight: "250px",
  });
</script>

