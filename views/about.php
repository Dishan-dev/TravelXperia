<?php
require_once __DIR__ . '/../config/header.php';
?>

<style>
    /* Hero Section to match home.php */
    .about-hero {
        min-height: 80vh;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(54, 52, 48, 0.6) 0%, rgba(11, 11, 11, 0.4) 100%),url('../assets/images/hero5.jpg');
        background-size: cover;
        background-position: bottom;
        background-attachment: fixed;
    }

    /* Content sections to match home.php's dark theme */
    .content-section {
        background: linear-gradient(135deg, #5d1020ff 0%, #5d1020ff 100%);
    }

    /* Feature cards with glass effect */
    .feature-card {
        backdrop-filter: blur(20px);
        background: rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        transition: all 0.4s ease;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 2rem;
        text-align: center;
    }
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
    }

    /* Feature icon with matching gradient */
    .feature-icon {
        background: linear-gradient(135deg, #eab308 0%, #ef4444 100%);
        width: 4rem;
        height: 4rem;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.75rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 25px rgba(234, 181, 102, 0.4);
    }

    /* CTA section with matching gradient */
    .cta-section {
        background: linear-gradient(135deg, #5d1020ff 0%, #5d1020ff 100%);
    }

    /* Button styles from home.php */
    .btn-primary {
        background: linear-gradient(135deg, #eab308 0%, #ef4444 100%);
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
    }

    /* Floating elements for hero */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    .floating-element {
        animation: float 6s ease-in-out infinite;
    }
</style>

<body>
    <header>
        <!-- Navbar is included from header.php -->
    </header>

    <main>
        <!-- Hero Section -->
        <section class="about-hero flex items-center justify-center text-center text-white">
            <!-- Background elements from home.php -->
            <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-white/5 rounded-full blur-3xl floating-element"></div>
            <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-yellow-300/10 rounded-full blur-3xl floating-element" style="animation-delay: 2s;"></div>
            
            <div class="container mx-auto px-6 animate-fadeInUp relative z-10">
                <img src="../assets/images/logo3.png" alt="TravelXperia Logo" width="350px" class="mx-auto mb-6">
                <h1 class="text-4xl md:text-5xl font-bold">The Story of Travel</h1>
                <p class="text-xl text-white/80 mt-4 max-w-3xl mx-auto">We believe every journey holds a story worth sharing. Discover our mission to connect the world through authentic travel narratives.</p>
            </div>
        </section>

        <!-- Our Mission Section (Dark Theme) -->
        <section class="py-16 md:py-24 bg-white">
            <div class="container mx-auto px-6 animate-fadeInUp max-w-7xl mx-auto">
                <div class="text-center md:grid-cols-2 gap-12 items-center">
                    <div class="text-gray-600">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">A World of Stories, Told by You.</h2>
                        <p class="mb-4 leading-relaxed">TravelXperia is more than just a destination guide; it's a living library of authentic travel experiences, written by a global community of adventurers just like you. We believe the most memorable part of any journey isn't just the place, but the personal story that unfolds there.</p>
                        <p class="leading-relaxed">Here, every traveler is an author. We provide a beautiful canvas for you to share your unique perspective—from the bustling markets of Marrakech to the serene landscapes of Patagonia. Your stories create a rich tapestry that inspires others to explore, connect, and see the world through new eyes.</p>
                    </div>
                </div>
            </div>
        </section>


        <!-- How It Works Section (Dark Theme) -->
        <section class="py-16 md:py-24 text-black/900">
    
        </section>


    </main>

    <?php
    require_once __DIR__ . '/../config/footer.php';
    ?>
</body>
</html>