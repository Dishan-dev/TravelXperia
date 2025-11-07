<?php
require_once __DIR__ . '/../config/header.php';
?>

<style>
    /* Full Screen Hero Section */
    .hero-section {
        min-height: 100vh;
        position: relative;
        overflow: hidden;
    }

    .hero-background {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('../assets/images/hero.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    .hero-content {
        position: relative;
        z-index: 10;
    }

    /* Top Section Styles */
    .top-section {
        padding: 120px 0 80px 0;
        position: relative;
    }

    .featured-blog-card {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        overflow: hidden;
    }

    /* Stats Cards */
    .stat-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 16px;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    /* Buttons */
    .btn-primary {
        background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
        border: none;
        color: white;
        padding: 14px 32px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(234, 181, 102, 0.4);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(234, 157, 102, 0.6);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 14px 32px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(255, 255, 255, 0.1);
    }

    /* Map Section Styles */
    .map-section {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 80px 0;
    }

    #travelMap {
        height: 600px;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.6);
    }
    
    .map-container {
        position: relative;
        overflow: hidden;
        height: 600px;
    }
    
    .map-overlay-card {
        position: absolute;
        top: 20px;
        left: 20px;
        z-index: 1000;
        width: 33.333%;
        min-width: 380px;
        pointer-events: none;
    }
    
    .map-overlay-card > * {
        pointer-events: auto;
    }
    
    .map-marker {
        background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
        border: 3px solid white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        box-shadow: 0 4px 20px rgba(220, 150, 44, 0.6);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .map-marker:hover {
        transform: scale(1.3);
        box-shadow: 0 8px 30px rgba(234, 166, 102, 0.8);
    }
    
    .map-popup {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        border-radius: 16px;
        padding: 0;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
        max-width: 300px;
    }
    
    .location-stats {
        background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
        color: white;
        padding: 20px;
        border-radius: 16px 16px 0 0;
    }
    
    .map-controls {
        position: absolute;
        bottom: 30px;
        right: 30px;
        z-index: 1000;
        display: flex;
        gap: 10px;
    }
    
    .map-btn {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        border-radius: 12px;
        padding: 12px 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
    
    .map-btn:hover {
        background: rgba(255, 255, 255, 1);
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }

    /* Blog Cards */

    .blog-card {
        backdrop-filter: blur(20px);
        background: rgba(255, 255, 255, 0.77);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.8);
    }

    .blog-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
    }

    .blog-image {
        height: 200px;
        background-size: cover;
        background-position: center;
        transition: transform 0.4s ease;
    }

    .blog-card:hover .blog-image {
        transform: scale(1.1);
    }

    .category-tag {
        background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    /* Recent Cards */
    .recent-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.8);
    }

    .recent-card:hover {
        transform: translateX(5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    /* Section Backgrounds */
    .blogs-section {
        background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
        
    }


    /* Animations */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    .floating-element {
        animation: float 6s ease-in-out infinite;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .hero-container {
            flex-direction: column;
        }
        
        .hero-content, .hero-map {
            flex: none;
            width: 100%;
        }
        
        .map-overlay-card {
            position: relative;
            width: 100%;
            min-width: auto;
            top: 0;
            left: 0;
            margin-bottom: 24px;
        }
        
        #travelMap {
            height: 400px;
        }
    }

    /* Hero Layout */
    .hero-container {
        display: flex;
        gap: 24px;
        align-items: stretch;
    }
    
    .hero-content {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .hero-map {
        flex: 2;
        position: relative;
    }
</style>

<!-- Full Screen Hero Section with Top Featured Blog -->
<section class="hero-section">
    <!-- Background with Gradient Overlay -->
    <div class="hero-background">
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-white/5 rounded-full blur-3xl floating-element"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-yellow-300/10 rounded-full blur-3xl floating-element" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 w-72 h-72 bg-blue-300/10 rounded-full blur-3xl floating-element" style="animation-delay: 4s;"></div>
    </div>

    <!-- Top Section: Featured Travel Blog -->
    <div class="top-section">
    <div class="container mx-auto px-6 max-w-7xl hero-content">
        <div class="featured-blog-card p-8 max-w-4xl mx-auto animate-fadeInUp">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <!-- Left Content -->
                <div class="space-y-6">
                    <div class="flex items-center space-x-3 mb-4">
                        <span class="category-tag">Featured Story</span>
                        <span class="text-sm text-white">Latest Journey</span>
                    </div>
                    
                    <h1 class="text-4xl lg:text-5xl font-bold text-white/80 leading-tight">
                        A Drive Through<br>
                        <span class="bg-clip-text bg-gradient-to-r from-orange-400 to-yellow-500">
                            Autumn Trails
                        </span>
                    </h1>
                    
                    <p class="text-lg text-white/80 leading-relaxed">
                        Experience the calm rhythm of an autumn road trip through misty forests and golden valleys. 
                        As the leaves turn to shades of amber and rust, every curve of the road tells a story of quiet beauty, 
                        crisp air, and moments that slow down time.
                    </p>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <button onclick="location.href='../views/blogs.php'" class="btn-primary inline-flex items-center justify-center">
                            <i class="fas fa-book-open mr-3"></i>
                            Join the Journey
                        </button>
                        <button onclick="location.href='../views/new.php'" class="btn-secondary inline-flex items-center justify-center text-gray-700 border border-gray-300">
                            <i class="fas fa-edit mr-3"></i>
                            Write Your Story
                        </button>
                    </div>
                </div>

                <!-- Right Content - Featured Image -->
                <div class="relative hidden lg:block">
                    <div class="hero-image2 rounded-2xl overflow-hidden shadow-2xl">
                        <img 
                            src="../assets/images/hero2.jpg" 
                            alt="Autumn Road Trip" 
                            class="w-full h-64 lg:h-80 object-cover"
                        >
                    </div>
                    <div class="absolute -bottom-4 -left-4 bg-white rounded-xl p-4 shadow-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-yellow-400 rounded-full flex items-center justify-center text-white font-semibold">
                                DB
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Daniel Brooks</p>
                                <p class="text-sm text-gray-500">Travel Writer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2">
        <div class="animate-bounce cursor-pointer">
            <i class="fas fa-chevron-down text-white text-2xl"></i>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="container mx-auto px-6 max-w-7xl animate-fadeInUp">
        <div class="hero-container">
            <!-- Content Card - 1/3 of the space -->
            <div class="hero-content">
                <div class="glass-card rounded-2xl p-8 h-full">
                    <div class="flex items-center mb-6">
                        <h1 class="text-3xl font-bold text-gray-900">Explore Travel Stories</h1>
                    </div>
                    
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        Discover authentic travel experiences shared by our global community. Click on any location to read personal stories and adventures from fellow travelers around the world.
                    </p>
                    
                    <!-- Quick Stats -->
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <div class="text-center p-4 rounded-xl bg-white/50 backdrop-blur-sm border border-yellow/30">
                                <div class="text-2xl font-bold text-yellow-600">127</div>
                                <div class="text-xs text-gray-500 font-medium">Countries</div>
                            </div>
                            <div class="text-center p-4 rounded-xl bg-white/50 backdrop-blur-sm border border-yellow/30">
                                <div class="text-2xl font-bold text-yellow-600">2.4K</div>
                                <div class="text-xs text-gray-500 font-medium">Stories</div>
                            </div>
                            <div class="text-center p-4 rounded-xl bg-white/50 backdrop-blur-sm border border-yellow/30">
                                <div class="text-2xl font-bold text-yellow-600">156</div>
                                <div class="text-xs text-gray-500 font-medium">Cities</div>
                        </div>
                    </div>
                    
                    <!-- Search Bar -->
                    <div class="relative mb-6 flex">
                        <input 
                            type="text" 
                            id="mapSearch"
                            placeholder="E.g., Paris, Tokyo, New York" 
                            class="search-input w-full px-6 py-4 rounded-l-2xl text-gray-700 placeholder-gray-500 focus:outline-none border border-gray-300 focus:border-yellow-500"
                        >
                        <button id="mapSearchBtn" class="px-5 bg-yellow-500 text-white rounded-r-2xl hover:bg-yellow-600 transition-colors" title="Search Location">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    
                    <!-- Quick Filters -->
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Filter by Region</h3>
                        <div class="flex flex-wrap gap-2">
                            <button class="category-chip active px-4 py-2 rounded-xl text-sm font-semibold bg-yellow-200 text-gray-900">
                                All
                            </button>
                            <button class="category-chip px-4 py-2 rounded-xl text-sm font-semibold text-gray-700 bg-yellow-100/50">
                                Asia
                            </button>
                            <button class="category-chip px-4 py-2 rounded-xl text-sm font-semibold text-gray-700 bg-yellow-100/50">
                                Europe
                            </button>
                            <button class="category-chip px-4 py-2 rounded-xl text-sm font-semibold text-gray-700 bg-yellow-100/50">
                                Americas
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Interactive Map - 2/3 of the space -->
            <div class="hero-map">
                <div class="map-container rounded-2xl">
                    <div id="travelMap"></div>
                    
                    <!-- Map Controls -->
                    <div class="map-controls">
                        <button id="zoomIn" class="map-btn" title="Zoom In">
                            <i class="fas fa-plus text-gray-700"></i>
                        </button>
                        <button id="zoomOut" class="map-btn" title="Zoom Out">
                            <i class="fas fa-minus text-gray-700"></i>
                        </button>
                        <button id="resetView" class="map-btn" title="Reset View">
                            <i class="fas fa-globe-americas text-gray-700"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Travel Blogs Section -->
<section class="blogs-section py-20">
    <div class="container mx-auto px-6 max-w-7xl animate-fadeInUp">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold text-white mb-4">
                Popular Travel Stories
            </h2>
            <p class="text-xl text-white max-w-3xl mx-auto">
                Discover the most captivating travel experiences shared by our global community of adventurers and storytellers.
            </p>
        </div>

        <!-- Blog Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <?php
            require_once __DIR__ . '/../config/db.php';
            // Fetch top 3 most liked posts
            $popular_stmt = $pdo->query("
                SELECT bp.*, u.username 
                FROM posts bp 
                LEFT JOIN user u ON bp.user_id = u.id 
                WHERE bp.published = 1 
                ORDER BY bp.likes_count DESC 
                LIMIT 3
            ");
            $popular_posts = $popular_stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($popular_posts as $p):
                $first_tag = !empty($p['tags']) ? explode(',', $p['tags'])[0] : 'Travel';
            ?>
            <div class="blog-card group">
                <a href="../views/post.php?id=<?= $p['id'] ?>">
                    <div class="blog-image" style="background-image: url('<?= htmlspecialchars($p['image'] ?: '/assets/images/hero.jpg') ?>')">
                        <div class="h-full w-full bg-black/20 flex items-end justify-start p-6">
                            <span class="category-tag"><?= htmlspecialchars($first_tag) ?></span>
                        </div>
                    </div>
                </a>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm text-gray-500"><?= date('M d, Y', strtotime($p['created_at'])) ?></span>
                        <span class="text-sm text-gray-500"><?= htmlspecialchars($p['read_time'] ?? '5') ?> min read</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-yellow-800 transition-colors">
                        <a href="../views/post.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></a>
                    </h3>
                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-red-500 to-yellow-500 rounded-full flex items-center justify-center text-white font-semibold">
                                <?= htmlspecialchars(substr($p['username'] ?? 'U', 0, 2)) ?>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800"><?= htmlspecialchars($p['username'] ?? 'Author') ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 text-gray-500">
                            <span class="flex items-center gap-1"><i class="fas fa-heart"></i> <?= $p['likes_count'] ?></span>
                            <span class="flex items-center gap-1"><i class="fas fa-comment"></i> <?= $p['comments_count'] ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- View All Button -->
        
    </div>
</section>

<!-- Recent Activity & Sidebar Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6 max-w-7xl animate-fadeInUp">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-3">
                <h2 class="text-3xl font-bold text-gray-800 mb-8">Recent Travel Updates</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php
                    // Fetch the 4 most recent posts
                    $recent_stmt = $pdo->query("
                        SELECT bp.id, bp.title, bp.content, bp.image, bp.created_at, u.username 
                        FROM posts bp 
                        LEFT JOIN user u ON bp.user_id = u.id 
                        WHERE bp.published = 1 
                        ORDER BY bp.created_at DESC 
                        LIMIT 4
                    ");
                    $recent_posts = $recent_stmt->fetchAll(PDO::FETCH_ASSOC);

                    // Helper function to create a short excerpt
                    function create_recent_excerpt($text, $length = 80) {
                        if (strlen($text) > $length) {
                            $text = substr($text, 0, $length);
                            $text = substr($text, 0, strrpos($text, ' ')) . '...';
                        }
                        return $text;
                    }

                    foreach ($recent_posts as $post):
                    ?>
                    <a href="../views/post.php?id=<?= $post['id'] ?>" class="recent-card group block">
                        <div class="flex items-start space-x-4">
                            <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0">
                                <img src="<?= htmlspecialchars($post['image'] ?: 'https://images.unsplash.com/photo-1523908511403-7fc7b25592f4?w=200&q=80') ?>" 
                                     alt="<?= htmlspecialchars($post['title']) ?>" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-800 mb-2 group-hover:text-yellow-600 transition-colors">
                                    <?= htmlspecialchars($post['title']) ?>
                                </h3>
                                <p class="text-sm text-gray-600 mb-2">
                                    <?= htmlspecialchars(create_recent_excerpt($post['content'])) ?>
                                </p>
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span>By <?= htmlspecialchars($post['username'] ?? 'Author') ?></span>
                                    <span><?= date('M j, Y', strtotime($post['created_at'])) ?></span>
                                </div>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                    
                    <div class="mt-6 pt-6 border-t border-purple-100">
                        <h4 class="font-semibold text-gray-800 mb-3">Join Our Community</h4>
                        <p class="text-sm text-gray-600 mb-4">
                            Get weekly travel inspiration and exclusive destination guides.
                        </p>
                        <div class="flex space-x-2">
                            <input type="email" placeholder="Your email" class="flex-1 px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                            <button class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition-colors">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>

<?php
// Fetch all posts with coordinates to display on the map
$map_posts_stmt = $pdo->query("
    SELECT id, title, content, image, latitude, longitude, user_id 
    FROM posts 
    WHERE published = 1 AND latitude IS NOT NULL AND longitude IS NOT NULL
");
$map_locations = $map_posts_stmt->fetchAll(PDO::FETCH_ASSOC);

# Helper function to create a short excerpt for the map popup
function create_map_excerpt($text, $length = 70) {
    $text = strip_tags($text);
    if (strlen($text) > $length) {
        $text = substr($text, 0, $length);
        $text = substr($text, 0, strrpos($text, ' ')) . '...';
    }
    return $text;
}
?>

<!-- JavaScript for Interactive Map -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize the map
    const map = L.map('travelMap', { zoomControl: false }).setView([20, 0], 2.5);
    
    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
        attribution: '© OpenStreetMap, © CartoDB',
        maxZoom: 20
    }).addTo(map);

    // --- NEW: Use dynamic data from PHP ---
    const travelLocations = <?= json_encode(array_map(function($post) {
        return [
            'id' => $post['id'],
            'lat' => (float)$post['latitude'],
            'lng' => (float)$post['longitude'],
            'title' => htmlspecialchars($post['title']),
            'excerpt' => htmlspecialchars(create_map_excerpt($post['content'])),
        ];
    }, $map_locations)) ?>;

    const travelIcon = L.divIcon({
        html: '<div class="map-marker"></div>',
        iconSize: [20, 20],
        className: 'custom-marker'
    });

    const markers = []; // Store markers to find the closest one later
    travelLocations.forEach(location => {
        const marker = L.marker([location.lat, location.lng], { icon: travelIcon })
            .addTo(map)
            .bindPopup(`
                <div class="map-popup">
                    <div class="location-stats">
                        <h3 class="font-bold text-lg">${location.title}</h3>
                        <p class="text-sm opacity-90">by ${location.author}</p>
                    </div>
                    <div class="p-4">
                        <p class="text-sm text-gray-600 mb-2">${location.excerpt}</p>
                        <a href="../views/post.php?id=${location.id}" class="w-full block text-center bg-yellow-500 text-white py-2 rounded-lg hover:bg-yellow-600 transition duration-200 text-sm font-semibold">
                            Read Story
                        </a>
                    </div>
                </div>
            `);
        markers.push(marker);
    });

    // --- NEW: Search Functionality ---
    const searchInput = document.getElementById('mapSearch');
    const searchBtn = document.getElementById('mapSearchBtn');

    async function searchLocation() {
        const query = searchInput.value;
        if (!query) return;

        // --- CHANGE HERE ---
        // Call your local proxy script instead of the external API
        const response = await fetch(`../src/geocode.php?q=${encodeURIComponent(query)}`);
        
        if (!response.ok) {
            alert('An error occurred while searching. Please try again later.');
            return;
        }

        const data = await response.json();

        if (data && data.length > 0) {
            const result = data[0];
            const latLng = L.latLng(result.lat, result.lon);

            // Fly to the location
            map.flyTo(latLng, 10, {
                animate: true,
                duration: 2
            });

            // Find the closest marker to the searched location
            let closestMarker = null;
            let minDistance = Infinity;

            markers.forEach(marker => {
                const distance = latLng.distanceTo(marker.getLatLng());
                if (distance < minDistance) {
                    minDistance = distance;
                    closestMarker = marker;
                }
            });

            // Open the popup of the closest marker after the animation
            if (closestMarker) {
                setTimeout(() => {
                    closestMarker.openPopup();
                }, 2100); // Delay should be slightly longer than the flyTo duration
            }
        } else {
            alert('Location not found. Please try another search.');
        }
    }

    searchBtn.addEventListener('click', searchLocation);
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            searchLocation();
        }
    });

    // Map controls functionality
    document.getElementById('zoomIn').addEventListener('click', () => map.zoomIn());
    document.getElementById('zoomOut').addEventListener('click', () => map.zoomOut());
    document.getElementById('resetView').addEventListener('click', () => map.flyTo([20, 0], 2.5));

    // Smooth scroll for the scroll indicator
    document.querySelector('.animate-bounce').addEventListener('click', function() {
        window.scrollTo({
            top: document.querySelector('.map-section').offsetTop,
            behavior: 'smooth'
        });
    });
});
</script>
<?php
require_once __DIR__ . '/../config/footer.php';
?>