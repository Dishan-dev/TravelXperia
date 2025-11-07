<?php
require_once __DIR__ . '/../config/header.php';
require_once __DIR__ . '/../config/db.php';

// --- 1. CONFIGURATION & PARAMETERS ---
$posts_per_page = 9;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $posts_per_page;

// Get filter parameters from URL
$search_query = trim($_GET['search'] ?? '');
$selected_tag = trim($_GET['tag'] ?? '');

// --- 2. BUILD THE DATABASE QUERY (FIXED table name) ---
$base_sql = "FROM posts bp LEFT JOIN user u ON bp.user_id = u.id WHERE bp.published = 1";
$params = [];

if (!empty($search_query)) {
    $base_sql .= " AND (bp.title LIKE ? OR bp.content LIKE ? OR u.username LIKE ?)";
    $search_param = "%{$search_query}%";
    array_push($params, $search_param, $search_param, $search_param);
}

if (!empty($selected_tag)) {
    $base_sql .= " AND FIND_IN_SET(?, bp.tags)";
    $params[] = $selected_tag;
}

// --- 3. FETCH POSTS FOR THE CURRENT PAGE (FIXED parameters) ---
// Use positional '?' placeholders for everything to be consistent
$posts_sql = "SELECT bp.id, bp.title, bp.content, bp.image, bp.tags, bp.created_at, u.username, bp.likes_count, bp.comments_count " . $base_sql . " ORDER BY bp.created_at DESC LIMIT ? OFFSET ?";
$stmt = $pdo->prepare($posts_sql);

// Add limit and offset to the parameters array
$params[] = $posts_per_page;
$params[] = $offset;

// Bind all parameters dynamically
foreach ($params as $key => $value) {
    // Use PARAM_INT for the last two parameters (limit and offset)
    $param_type = ($key >= count($params) - 2) ? PDO::PARAM_INT : PDO::PARAM_STR;
    $stmt->bindValue($key + 1, $value, $param_type);
}

$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);


// --- 4. GET TOTAL POST COUNT FOR PAGINATION (FIXED) ---
// The parameters for the count query do NOT include limit and offset
$count_params = array_slice($params, 0, -2);
$count_sql = "SELECT COUNT(bp.id) " . $base_sql;
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($count_params);
$total_posts = $count_stmt->fetchColumn();
$total_pages = ceil($total_posts / $posts_per_page);

// --- 5. FETCH ALL UNIQUE TAGS FOR FILTER BUTTONS (FIXED table name) ---
$tags_stmt = $pdo->query("SELECT GROUP_CONCAT(tags) FROM posts WHERE published = 1 AND tags IS NOT NULL AND tags != ''");
$all_tags_str = $tags_stmt->fetchColumn();
$all_tags = [];
if ($all_tags_str) {
    $tags_array = explode(',', $all_tags_str);
    $tags_array = array_map('trim', $tags_array);
    $all_tags = array_slice(array_unique(array_filter($tags_array)), 0, 7); // Get top 7 unique tags
}

// Helper function to create a short summary
function create_excerpt($text, $length = 100) {
    $text = strip_tags($text);
    if (strlen($text) > $length) {
        $text = substr($text, 0, $length);
        $text = substr($text, 0, strrpos($text, ' '));
        $text .= '...';
    }
    return $text;
}
?>

<style>
    .blogs-hero {
        background-image: linear-gradient(135deg, rgba(54, 52, 48, 0.4) 0%, rgba(62, 34, 16, 0.23) 100%), url('../assets/images/hero4.jpg');
        background-size: cover;
        background-position: center;
    }
    .search-form {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.2);
    }
    .search-input {
        background: transparent;
        color: white;
        border: none;
    }
    .search-input::placeholder { color: rgba(255,255,255,0.7); }
    .search-input:focus { outline: none; }
    .tag-filter-btn {
        background: rgba(218, 159, 32, 0.7);
        color: white;
        border: 1px solid rgba(255,255,255,0.2);
        transition: all 0.3s ease;
    }
    .tag-filter-btn:hover {
        background: rgba(222, 175, 47, 0.53);
        transform: translateY(-2px);
    }
    .tag-filter-btn.active {
        background: linear-gradient(135deg, #5d1020ff 0%, #d29f1eff 100%);
        color: white;
        border-color: transparent;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    .blog-card {
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
    }
    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.12);
    }
    .blog-card-tag {
        background-color: #f3f4f6;
        color: #4b5563;
        font-size: 12px;
        font-weight: 500;
    }
    .pagination-link {
        background-color: #fff;
        color: #374151;
        border: 1px solid #e5e7eb;
    }
    .pagination-link.active, .pagination-link:hover {
        background: #5d1020;
        color: white;
        border-color: #5d1020;
    }
    .pagination-link.disabled {
        background-color: #f3f4f6;
        color: #9ca3af;
        pointer-events: none;
    }
</style>

<main>
    <!-- Hero and Search Section -->
    <section class="blogs-hero py-24 md:py-32 text-white text-center">
        <div class="container mx-auto px-6">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">The Travel Log</h1>
            <p class="text-lg md:text-xl text-white/90 mb-8 max-w-2xl mx-auto">Stories from the road, tips for the trail, and inspiration for your next adventure.</p>
            
            <form action="blogs.php" method="GET" class="max-w-2xl mx-auto p-3 rounded-full search-form flex items-center">
                <i class="fas fa-search text-white/70 mx-4"></i>
                <input type="search" name="search" class="search-input w-full text-lg" placeholder="Search for stories, places, or authors..." value="<?= htmlspecialchars($search_query) ?>">
                <button type="submit" class="btn-primary text-sm font-semibold px-6 py-2.5 rounded-full mr-1">Search</button>
            </form>
        </div>
    </section>

    <!-- Filters and Blog Grid -->
    <section class="py-16 md:py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            <!-- Tag Filters -->

            <!-- Blog Post Grid -->
            <?php if (empty($posts)): ?>
                <div class="text-center text-gray-600">
                    <h3 class="text-2xl font-semibold mb-2">No Stories Found</h3>
                    <p>Try adjusting your search or filter to find what you're looking for.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
                    <?php foreach ($posts as $post): ?>
                        <div class="blog-card flex flex-col">
                            <a href="post.php?id=<?= $post['id'] ?>" class="block">
                                <div class="relative">
                                    <img src="<?= htmlspecialchars($post['image'] ?: 'https://via.placeholder.com/800x520?text=No+Image') ?>" alt="<?= htmlspecialchars($post['title']) ?>" class="w-full h-52 object-cover">
                                    <?php $first_tag = !empty($post['tags']) ? explode(',', $post['tags'])[0] : ''; ?>
                                    <?php if ($first_tag): ?>
                                        <span class="blog-card-tag absolute top-4 left-4 px-3 py-1 rounded-full"><?= htmlspecialchars(trim($first_tag)) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-bold text-gray-900 mb-3 leading-snug"><?= htmlspecialchars($post['title']) ?></h3>
                                    <p class="text-gray-600 text-sm mb-4"><?= htmlspecialchars(create_excerpt($post['content'])) ?></p>
                                </div>
                            </a>
                            <div class="p-6 pt-0 mt-auto">
                                <div class="flex items-center justify-between text-sm text-gray-500 pt-4 border-t border-gray-100">
                                    <span class="font-medium text-gray-700"><?= htmlspecialchars($post['username'] ?? 'Author') ?></span>
                                    <div class="flex items-center gap-4">
                                        <span class="flex items-center gap-1"><i class="fas fa-heart"></i> <?= $post['likes_count'] ?></span>
                                        <span class="flex items-center gap-1"><i class="fas fa-comment"></i> <?= $post['comments_count'] ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="flex justify-center items-center gap-3 mt-16">
                    <a href="?page=<?= $current_page - 1 ?>&search=<?= urlencode($search_query) ?>&tag=<?= urlencode($selected_tag) ?>" class="pagination-link px-4 py-2 rounded-lg font-semibold <?= $current_page <= 1 ? 'disabled' : '' ?>">
                        <i class="fas fa-arrow-left mr-2"></i> Previous
                    </a>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?= $i ?>&search=<?= urlencode($search_query) ?>&tag=<?= urlencode($selected_tag) ?>" class="pagination-link w-10 h-10 flex items-center justify-center rounded-lg font-semibold <?= $i === $current_page ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <a href="?page=<?= $current_page + 1 ?>&search=<?= urlencode($search_query) ?>&tag=<?= urlencode($selected_tag) ?>" class="pagination-link px-4 py-2 rounded-lg font-semibold <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
                        Next <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    const blogCards = document.querySelectorAll('.blog-card');
    const searchForm = document.querySelector('.search-form');
    const resultsContainer = document.querySelector('.grid'); // The container for blog cards
    const noResultsMessage = document.querySelector('.text-center.text-gray-600');
    const pagination = document.querySelector('.flex.justify-center.items-center.gap-3');

    // Prevent the form from submitting on Enter, as we handle search live
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
    });

    searchInput.addEventListener('input', function() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        blogCards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const excerpt = card.querySelector('p').textContent.toLowerCase();
            const author = card.querySelector('.font-medium').textContent.toLowerCase();

            const isMatch = title.includes(searchTerm) || excerpt.includes(searchTerm) || author.includes(searchTerm);

            if (isMatch) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Show or hide the "No Stories Found" message
        if (noResultsMessage) {
            noResultsMessage.style.display = visibleCount === 0 ? 'block' : 'none';
        }
        
        // Hide pagination during a live filter to avoid confusion
        if (pagination) {
            pagination.style.display = searchTerm ? 'none' : 'flex';
        }
    });
});
</script>

<?php require_once __DIR__ . '/../config/footer.php'; ?>