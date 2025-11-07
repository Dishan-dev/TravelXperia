<?php
// Include the header and the Composer autoloader
require_once __DIR__ . '/../config/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/Parsedown.php'; // <-- Add this line

// 1. Fetch Post Data
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($post_id <= 0) {
    http_response_code(404);
    echo '<div class="text-white text-center p-20">Error: Post ID is missing or invalid.</div>';
    require_once __DIR__ . '/../config/footer.php';
    exit;
}

// Corrected table name from 'posts' to 'blogPost'
$stmt = $pdo->prepare("
    SELECT bp.*, u.username 
    FROM posts bp 
    LEFT JOIN user u ON bp.user_id = u.id 
    WHERE bp.id = ? AND bp.published = 1
");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    http_response_code(404);
    echo '<div class="text-white text-center p-20"><h2>Story Not Found</h2><p>This post may have been moved or deleted.</p></div>';
    require_once __DIR__ . '/../config/footer.php';
    exit;
}

// 2. Prepare Images Array
$images = [];
if (!empty($post['image'])) {
    $images[] = $post['image']; // Main cover image
}
if (!empty($post['images'])) {
    $additional_images = json_decode($post['images'], true);
    if (is_array($additional_images)) {
        $images = array_merge($images, $additional_images);
    }
}
// Add a fallback for the cover image if none is set
if (empty($images)) {
    $images[] = 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1600&q=80';
}
$images = array_values(array_unique($images)); // Ensure no duplicate images

// 3. Check Ownership for Edit/Delete buttons
// Make sure the auth functions are available
if (file_exists(__DIR__ . '/../config/auth.php')) {
    require_once __DIR__ . '/../config/auth.php';
    $is_owner = function_exists('is_logged_in') && is_logged_in() && (int)current_user_id() === (int)$post['user_id'];
    $can_moderate = is_admin(); // Use the new helper function
} else {
    $is_owner = false;
    $can_moderate = false;
}


function esc($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// 4. Parse Markdown Content
$Parsedown = new Parsedown();
$parsed_content = $Parsedown->text($post['content']);

// 5. Fetch Comments
$comments_stmt = $pdo->prepare("
    SELECT c.*, u.username 
    FROM comments c 
    JOIN user u ON c.user_id = u.id 
    WHERE c.post_id = ? 
    ORDER BY c.created_at DESC
");
$comments_stmt->execute([$post_id]);
$comments = $comments_stmt->fetchAll(PDO::FETCH_ASSOC);

// 6. Check if current user has liked this post
$user_has_liked = false;
if ($is_owner || is_logged_in()) { // Use $is_owner as a proxy for is_logged_in being true
    $like_stmt = $pdo->prepare("SELECT id FROM likes WHERE post_id = ? AND user_id = ?");
    $like_stmt->execute([$post_id, current_user_id()]);
    if ($like_stmt->fetch()) {
        $user_has_liked = true;
    }
}
?>

<style>
    /* Main container and hero styles remain the same */
    .story-container { max-width: 100%; margin: 0 auto; background-color: #4a250bff; color: #d1d5db; }
    .story-hero { height: 70vh; min-height: 600px; position: relative; }
    .story-gradient { background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, transparent 50%, rgba(0,0,0,0.7) 100%); }
    
    /* Badge and button styles remain the same */
    .travel-tag { background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%); color: white; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3); }
    .author-avatar { width: 48px; height: 48px; background: linear-gradient(135deg, #ea9966ff 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 16px; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); }
    .location-badge, .read-time { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); color: white; padding: 8px 16px; border-radius: 20px; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; }
    .action-btn { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); color: #f3f4f6; padding: 10px 20px; border-radius: 12px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); }
    .action-btn:hover { background: rgba(255, 255, 255, 0.2); transform: translateY(-2px); }
    .btn-danger { background: rgba(239, 68, 68, 0.8); }
    .btn-danger:hover { background: rgba(239, 68, 68, 1); }

    /* NEW: Prose styles for the main content area */
    .prose { font-size: 1.1rem; line-height: 1.8; color: #d1d5db; }
    .prose h2, .prose h3 { font-weight: 700; color: #ffffff; margin-top: 2em; margin-bottom: 1em; line-height: 1.3; }
    .prose h2 { font-size: 1.75rem; }
    .prose h3 { font-size: 1.5rem; }
    .prose p { margin-bottom: 1.5em; }
    .prose a { color: #ea9966ff; text-decoration: underline; transition: color 0.2s ease; }
    .prose a:hover { color: #ffbe99; }
    .prose ul, .prose ol { margin-left: 1.5rem; margin-bottom: 1.5em; }
    .prose ul { list-style-type: disc; }
    .prose ol { list-style-type: decimal; }
    .prose li { margin-bottom: 0.5em; }
    .prose blockquote { border-left: 4px solid #97560cff; padding-left: 1.5rem; margin: 2em 0; font-style: italic; color: #e5e7eb; }
    .prose code { background-color: rgba(0,0,0,0.3); padding: 0.2em 0.4em; border-radius: 4px; font-family: monospace; }

    /* NEW: Sticky sidebar styles */
    .sticky-sidebar { position: sticky; top: 6rem; /* Adjust based on your navbar height */ }

    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
</style>

<article class="story-container">
    <!-- Hero Section -->
    <section class="story-hero relative overflow-hidden mb-12">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image:linear-gradient(135deg, rgba(64, 46, 9, 0.4) 0%, rgba(62, 28, 7, 0.23) 100%), url('<?= esc($images[0]) ?>');">
            <div class="absolute inset-0 story-gradient"></div>
        </div>
        <div class="relative z-10 h-full flex flex-col justify-end p-8 text-white max-w-7xl mx-auto">
            <div class="animate-fadeInUp" style="animation-delay: 0.2s;">
                <div class="flex flex-wrap gap-2 mb-4">
                    <?php $tags_array = !empty($post['tags']) ? explode(',', $post['tags']) : []; ?>
                    <?php if (!empty($tags_array[0])): ?>
                        <span class="travel-tag"><i class="fas fa-mountain mr-2"></i><?= esc(trim($tags_array[0])) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($post['location'])): ?>
                        <span class="location-badge"><i class="fas fa-map-marker-alt mr-2"></i><?= esc($post['location']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($post['read_time'])): ?>
                        <span class="read-time"><i class="fas fa-clock mr-2"></i><?= esc($post['read_time']) ?> min read</span>
                    <?php endif; ?>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4"><?= esc($post['title']) ?></h1>
                <?php if (!empty($post['subtitle'])): ?>
                    <p class="text-xl md:text-2xl text-white/90 leading-relaxed mb-6 max-w-3xl"><?= esc($post['subtitle']) ?></p>
                <?php endif; ?>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-6 border-t border-white/20">
                    <div class="flex items-center gap-4">
                        <div class="author-avatar"><?= esc(substr($post['username'] ?? 'U', 0, 2)) ?></div>
                        <div>
                            <p class="font-semibold text-lg"><?= esc($post['username'] ?? 'Anonymous') ?></p>
                            <p class="text-white/80 text-sm">Travel Storyteller</p>
                        </div>
                    </div>
                    <div class="absolute bottom-8 right-8 flex gap-3">
                        <?php if ($is_owner): ?>
                            <a href="edit.php?id=<?= $post_id ?>" class="action-btn">Edit Story</a>
                        <?php endif; ?>
                        <?php if ($is_owner || $can_moderate): ?>
                            <a href="../src/delete_post.php?id=<?= $post_id ?>" onclick="return confirm('Are you sure you want to permanently delete this post?');" class="action-btn btn-danger">Delete</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content & Gallery Section -->
    <div class="max-w-7xl mx-auto px-6 py-16 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-16">
            
            <!-- Column 1: The Story Content -->
            <div class="lg:col-span-2 prose animate-fadeInUp">
                <?= $parsed_content ?>
            </div>

            <!-- Column 2: Sticky Image Gallery Sidebar -->
            <?php if (count($images) > 1): ?>
            <aside class="lg:col-span-1 animate-fadeInUp" style="animation-delay: 0.2s;">
                <div class="sticky-sidebar">
                    <h3 class="text-xl font-semibold text-white mb-4">Journey Highlights</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <?php foreach (array_slice($images, 1) as $img): // Show all images except the cover ?>
                            <div class="group relative overflow-hidden rounded-lg">
                                <img src="<?= esc($img) ?>" alt="Travel highlight" class="w-full h-32 md:h-40 object-cover transform group-hover:scale-105 transition duration-300">
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition duration-300"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-sm text-gray-400 mt-4 italic">A collection of moments from the trip.</p>
                </div>
            </aside>
            <?php endif; ?>

        </div>
    </div>

    <!-- Comments and Like Section -->
    <section class="max-w-4xl mx-auto px-6 py-12">
        <div class="flex justify-between items-center mb-8">
            <h3 class="text-2xl font-bold text-white">Community Discussion (<?= count($comments) ?>)</h3>
            <button id="like-btn" class="action-btn text-lg font-semibold px-6 py-3 rounded-lg flex items-center gap-2 <?= $user_has_liked ? 'bg-red-500/80' : '' ?>">
                <i class="fas fa-heart"></i>
                <span id="like-count"><?= $post['likes_count'] ?></span>
            </button>
        </div>

        <!-- New Comment Form -->
        <?php if (is_logged_in()): ?>
        <div class="bg-gray-800/50 p-6 rounded-xl border border-gray-700 mb-12">
            <form action="../src/add_comment.php" method="POST">
                <input type="hidden" name="post_id" value="<?= $post_id ?>">
                <textarea name="content" rows="4" class="w-full p-3 bg-gray-900 rounded-lg text-gray-300 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Share your thoughts..."></textarea>
                <div class="text-right mt-4">
                    <button type="submit" class="btn-primary px-6 py-2">Post Comment</button>
                </div>
            </form>
        </div>
        <?php else: ?>
        <div class="bg-gray-800/50 p-6 rounded-xl border border-gray-700 mb-12 text-center">
            <p class="text-gray-300">Please <a href="/views/login.php" class="text-purple-400 font-semibold hover:underline">log in</a> to post a comment or like this story.</p>
        </div>
        <?php endif; ?>

        <!-- Existing Comments -->
        <div class="space-y-8">
            <?php foreach ($comments as $comment): ?>
            <div class="flex items-start gap-4">
                <div class="author-avatar flex-shrink-0"><?= esc(substr($comment['username'], 0, 2)) ?></div>
                <div class="flex-1 bg-gray-800/50 p-4 rounded-lg border border-gray-700">
                    <div class="flex justify-between items-center mb-2">
                        <p class="font-semibold text-white"><?= esc($comment['username']) ?></p>
                        <div class="flex items-center gap-4">
                            <p class="text-xs text-gray-400"><?= date('M j, Y \a\t g:ia', strtotime($comment['created_at'])) ?></p>
                            <?php if ($can_moderate): ?>
                                <a href="../src/delete_comment.php?id=<?= $comment['id'] ?>" onclick="return confirm('Are you sure you want to delete this comment?');" class="text-red-500 hover:text-red-400 text-xs" title="Admin: Delete Comment">
                                    <i class="fas fa-trash"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <p class="text-gray-300 leading-relaxed"><?= nl2br(esc($comment['content'])) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Footer with Tags -->
    <footer class="mt-16 px-6 max-w-7xl mx-auto pb-24 animate-fadeInUp">
        <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <?php if (!empty($tags_array)): ?>
                <div>
                    <h4 class="text-lg font-semibold text-white mb-3">Explore More Stories</h4>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($tags_array as $t): if (trim($t) === '') continue; ?>
                            <a href="landing.php?tag=<?= urlencode(trim($t)) ?>" class="inline-flex items-center px-4 py-2 bg-gray-700 rounded-full text-sm text-gray-200 font-medium hover:bg-purple-600 hover:text-white transition-all duration-300 shadow-sm border border-gray-600">
                                <i class="fas fa-hashtag mr-1"></i><?= esc(trim($t)) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                <div class="text-center lg:text-right">
                    <?php if (!empty($post['read_time'])): ?>
                        <div class="read-time inline-flex items-center"><i class="fas fa-clock mr-2"></i><?= esc($post['read_time']) ?> min inspiring read</div>
                    <?php endif; ?>
                    <p class="text-sm text-gray-400 mt-2">Published on <?= date('F j, Y', strtotime($post['created_at'])) ?></p>
                </div>
            </div>
        </div>
    </footer>
</article>

<script>
    // Add scroll animations
    document.addEventListener('DOMContentLoaded', function() {
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        document.querySelectorAll('.animate-fadeInUp').forEach(section => {
            section.classList.add('animation-target');
            observer.observe(section);
        });
    });

    // AJAX for Like Button
    const likeBtn = document.getElementById('like-btn');
    if (likeBtn) {
        likeBtn.addEventListener('click', function() {
            const postId = <?= $post_id ?>;
            const formData = new FormData();
            formData.append('post_id', postId);

            fetch('../src/toggle_like.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('like-count').textContent = data.likes_count;
                    if (data.liked) {
                        likeBtn.classList.add('bg-red-500/80');
                    } else {
                        likeBtn.classList.remove('bg-red-500/80');
                    }
                } else {
                    // If not logged in, redirect to login page
                    if (data.message.includes('logged in')) {
                        window.location.href = '/views/login.php';
                    } else {
                        alert(data.message);
                    }
                }
            })
            .catch(error => console.error('Error:', error));
        });
    }
</script>
<style>
    .animation-target { opacity: 0; transform: translateY(30px); transition: opacity 0.8s ease, transform 0.8s ease; }
    .animation-target.is-visible { opacity: 1; transform: translateY(0); }
</style>
