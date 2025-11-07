<?php
require_once __DIR__ . '/../config/header.php';

// Sample post data for UI testing (no DB)
$post = [
    'id' => 9999,
    'title' => 'A Week in the Alps — A Slow Travel Story',
    'subtitle' => 'Hiking, village cafés and mountain mornings that changed how I see the world.',
    'username' => 'TestUser',
    'created_at' => date('Y-m-d'),
    'tags' => 'Alps, Hiking, Slow-Travel, Mountains, Adventure',
    'read_time' => '4',
    'location' => 'Swiss Alps, Switzerland'
];

$images = [
    'https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1600&q=80',
    'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=1200&q=80',
    'https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=1200&q=80',
    'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?w=1200&q=80'
];

// For testing, force owner controls visible. Set to false to hide Edit/Delete.
$preview_owner = true;
$is_owner = $preview_owner;
?>

<style>
    /* Main container for the story */
    .story-container {
        max-width: 100%; /* Changed to full-width for dark mode bg */
        margin: 0 auto;
        background-color: #111827; /* bg-gray-900 */
        color: #d1d5db; /* text-gray-300 */
    }

    .story-hero {
        height: 70vh;
        min-height: 500px;
        position: relative;
    }

    .story-gradient {
        background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, transparent 50%, rgba(0,0,0,0.7) 100%);
    }

    /* Base story text styles */
    .story-text p {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        line-height: 1.8;
        font-size: 1.1rem;
        color: #d1d5db; /* text-gray-300 */
        margin-bottom: 1.5em;
    }
    
    .story-text h2 {
        font-size: 1.75rem; /* text-2xl */
        font-weight: 700;
        color: #ffffff; /* text-white */
        margin-bottom: 1rem;
    }

    .story-image-timeline {
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        transition: transform 0.3s ease;
        border: 2px solid rgba(255, 255, 255, 0.1);
    }
    
    .story-image-timeline:hover {
        transform: translateY(-5px) scale(1.03);
    }

    /* All hero badges and tags already look great on dark mode */
    .travel-tag {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .author-avatar {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 16px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .location-badge {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .read-time {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
    }
    
    .action-btn {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #f3f4f6; /* text-gray-100 */
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .action-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    .btn-danger {
        background: rgba(239, 68, 68, 0.8);
        color: white;
        border: 1px solid rgba(239, 68, 68, 0.4);
    }

    .btn-danger:hover {
        background: rgba(239, 68, 68, 1);
    }

    /* Animation */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeInUp {
        animation: fadeInUp 0.8s ease-out;
    }
</style>

<article class="story-container">
    <section class="story-hero relative overflow-hidden mb-12">
        <div 
            class="absolute inset-0 bg-cover bg-center bg-no-repeat"
            style="background-image: url('<?= htmlspecialchars($images[0]) ?>');"
        >
            <div class="absolute inset-0 story-gradient"></div>
        </div>
        
        <div class="relative z-10 h-full flex flex-col justify-end p-8 text-white max-w-7xl mx-auto">
            <div class="animate-fadeInUp">
                <div class="flex flex-wrap gap-2 mb-4">
                    <?php 
                    $tags = explode(',', $post['tags']);
                    $mainTag = trim($tags[0]);
                    ?>
                    <span class="travel-tag">
                        <i class="fas fa-mountain mr-2"></i>
                        <?= htmlspecialchars($mainTag) ?>
                    </span>
                    <span class="location-badge">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        <?= htmlspecialchars($post['location']) ?>
                    </span>
                    <span class="read-time">
                        <i class="fas fa-clock mr-2"></i>
                        <?= htmlspecialchars($post['read_time']) ?> min read
                    </span>
                </div>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4">
                    <?= htmlspecialchars($post['title']) ?>
                </h1>
                
                <p class="text-xl md:text-2xl text-white/90 leading-relaxed mb-6 max-w-3xl">
                    <?= htmlspecialchars($post['subtitle']) ?>
                </p>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-6 border-t border-white/20">
                    <div class="flex items-center gap-4">
                        <div class="author-avatar">
                            <?= substr($post['username'], 0, 2) ?>
                        </div>
                        <div>
                            <p class="font-semibold text-lg"><?= htmlspecialchars($post['username']) ?></p>
                            <p class="text-white/80 text-sm">Travel Storyteller</p>
                        </div>
                    </div>

                    <?php if ($is_owner): ?>
                        <div class="flex items-center gap-3">
                            <a href="edit.php?id=<?= $post['id'] ?>" class="action-btn inline-flex items-center">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Story
                            </a>
                            <form method="POST" action="../src/delete_post.php" onsubmit="return confirm('Are you sure you want to delete this beautiful travel story?');" class="inline-block">
                                <input type="hidden" name="id" value="<?= $post['id'] ?>">
                                <button type="submit" class="action-btn btn-danger inline-flex items-center">
                                    <i class="fas fa-trash mr-2"></i>
                                    Delete
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <div class="relative max-w-4xl mx-auto py-24 px-6">
        
        <h2 class="text-center text-3xl font-bold text-white mb-20 relative">
            <span class="absolute top-1/2 left-0 w-1/4 h-0.5 bg-gray-700"></span>
            <span class="relative z-10 px-6">ABOUT THE JOURNEY</span>
            <span class="absolute top-1/2 right-0 w-1/4 h-0.5 bg-gray-700"></span>
        </h2>
        

        <div class="relative mb-20 animate-fadeInUp">
            <div class="absolute left-1/2 top-0 h-full w-0.5 bg-gray-700 -translate-x-1/2" style="z-index: 0;"></div>
            <div class="absolute left-1/2 top-4 w-5 h-5 bg-blue-500 rounded-full -translate-x-1/2 border-4 border-gray-900 z-10"></div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                
                <div class="story-text text-right pr-12">
                    <h3 class="text-sm uppercase text-blue-400 font-semibold mb-2">Chapter 1</h3>
                    <h2>The First Light</h2>
                    <p>
                        The alarm was set for sunrise, and for once I obeyed it. The valley was wrapped in a soft blue hush, 
                        and the mountain paths—those ribbons I had studied on maps—looked like invitations. I learned quickly 
                        that slow travel is less about moving slowly and more about allowing space for small discoveries.
                    </p>
                </div>
                
                <div class="pl-12">
                    <img 
                        src="<?= htmlspecialchars($images[1]) ?>" 
                        alt="Mountain trail at sunrise" 
                        class="story-image-timeline w-full h-auto object-cover"
                    >
                </div>
            </div>
        </div>

        <div class="relative mb-20 animate-fadeInUp">
            <div class="absolute left-1/2 top-0 h-full w-0.5 bg-gray-700 -translate-x-1/2" style="z-index: 0;"></div>
            <div class="absolute left-1/2 top-4 w-5 h-5 bg-blue-500 rounded-full -translate-x-1/2 border-4 border-gray-900 z-10"></div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                
                <div class="pl-12 order-first">
                    <img 
                        src="<?= htmlspecialchars($images[2]) ?>" 
                        alt="Village cafe and local encounters" 
                        class="story-image-timeline w-full h-auto object-cover"
                    >
                </div>

                <div class="story-text text-left pr-12">
                    <h3 class="text-sm uppercase text-blue-400 font-semibold mb-2">Chapter 2</h3>
                    <h2>Mountain Encounters</h2>
                    <p>
                        On the second day I met Anya, a shepherd who offered me coffee and a map drawn on a napkin. 
                        She showed me a shortcut across a ridge where wildflowers formed a corridor of color. 
                        Conversations with locals became the real landmarks of the trip.
                    </p>
                </div>
                
            </div>
        </div>

        <div class="relative mb-20 animate-fadeInUp">
            <div class="absolute left-1/2 top-0 h-full w-0.5 bg-gray-700 -translate-x-1/2" style="z-index: 0;"></div>
            <div class="absolute left-1/2 top-4 w-5 h-5 bg-blue-500 rounded-full -translate-x-1/2 border-4 border-gray-900 z-10"></div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                
                <div class="story-text text-right pr-12">
                    <h3 class="text-sm uppercase text-blue-400 font-semibold mb-2">Chapter 3</h3>
                    <h2>Summit Reflections</h2>
                    <p>
                        There were moments of physical strain—long climbs and sore feet—but each challenge came with 
                        a peak view and a new friend at the summit. I began to measure time not by hours, but by vistas 
                        and conversations. The mountains taught me how quiet can be a refuge.
                    </p>
                </div>
                
                <div class="pl-12">
                    <img 
                        src="<?= htmlspecialchars($images[3]) ?>" 
                        alt="Sunrise over the valley" 
                        class="story-image-timeline w-full h-auto object-cover"
                    >
                </div>
            </div>
        </div>
        
    </div>
    <section class="mt-16 px-6 max-w-7xl mx-auto animate-fadeInUp">
        <h3 class="text-2xl font-bold text-white mb-8 flex items-center justify-center">
            <i class="fas fa-images mr-3 text-purple-400"></i>
            Journey Highlights
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($images as $i => $img): if ($i === 0) continue; ?>
                <div class="group relative overflow-hidden rounded-2xl shadow-lg">
                    <img 
                        src="<?= htmlspecialchars($img) ?>" 
                        alt="Travel highlight <?= $i ?>" 
                        class="w-full h-64 object-cover transform group-hover:scale-105 transition duration-500"
                    >
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition duration-300 flex items-end justify-start p-4">
                        <span class="text-white text-sm font-medium opacity-0 group-hover:opacity-100 transition duration-300">
                            Chapter <?= $i ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <footer class="mt-16 px-6 max-w-7xl mx-auto pb-24 animate-fadeInUp">
        <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <h4 class="text-lg font-semibold text-white mb-3">Explore More Stories</h4>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach (explode(',', $post['tags']) as $t): $t = trim($t); if ($t === '') continue; ?>
                            <a 
                                href="landing.php?tag=<?= urlencode($t) ?>" 
                                class="inline-flex items-center px-4 py-2 bg-gray-700 rounded-full text-sm text-gray-200 font-medium hover:bg-purple-600 hover:text-white transition-all duration-300 shadow-sm border border-gray-600"
                            >
                                <i class="fas fa-hashtag mr-1"></i>
                                <?= htmlspecialchars($t) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="text-center lg:text-right">
                    <div class="read-time inline-flex items-center">
                        <i class="fas fa-clock mr-2"></i>
                        <?= htmlspecialchars($post['read_time']) ?> min inspiring read
                    </div>
                    <p class="text-sm text-gray-400 mt-2">Published on <?= date('F j, Y', strtotime($post['created_at'])) ?></p>
                </div>
            </div>
        </div>
    </footer>
</article>

<script>
    // Add scroll animations
    document.addEventListener('DOMContentLoaded', function() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all animated sections
        document.querySelectorAll('.animate-fadeInUp').forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            section.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
            observer.observe(section);
        });
    });
</script>

<?php require_once __DIR__ . '/../config/footer.php'; ?>