<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="assets/images/favico.png" width="50px">
    <title>TravelXperia | Your Gateway to Adventure</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    .slider-slide {
        display: none;
        opacity: 0;
        transition: opacity 0.7s ease-in-out;
    }
    .slider-slide.active {
        display: flex;
        opacity: 1;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
        border: none;
        color: white;
        padding: 12px 32px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(222, 149, 23, 0.3);
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(228, 143, 25, 0.4);
    }
    
    .btn-secondary {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        padding: 12px 32px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }

    .travel-tag {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        border: none;
        color: white;
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
    }

    .author-badge {
        background: rgba(255, 255, 255, 0.15);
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
</style>

<div class="fullpage-slider relative h-screen w-full overflow-hidden">
    
    <!-- Logo in Top Right Corner -->
    <a href="views/home.php" class="absolute top-8 right-8 z-30 px-3 py-2" style="background-image: linear-gradient(135deg, rgba(116, 61, 13, 1) 0%, rgba(90, 38, 3, 1) 100%); border: 0.5px white solid; border-radius: 12px; drop-shadow: 0 4px 15px rgba(150, 75, 0, 0.3);">
        <img src="assets/images/logo3.png" alt="TravelXperia Logo" class="w-40 transition duration-300 hover:opacity-80" width="260px" height="auto">
    </a>

    <!-- Slide 1: Santorini Adventure -->
    <div class="slider-slide active h-full w-full items-end justify-start bg-cover bg-center" 
         style="background-image: linear-gradient(135deg, rgba(54, 52, 48, 0.56) 0%, rgba(62, 34, 16, 0.23) 100%), url('assets/images/landing1.jpg');">
        
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent"></div>
        
        <div class="relative container mx-auto px-6 max-w-6xl p-8 md:p-16 lg:p-24">
            <div class="lg:w-2/3">
                <div class="flex flex-wrap gap-3 mb-4">
                    <span class="travel-tag">
                        <i class="fas fa-umbrella-beach mr-2"></i>
                        Beach Paradise
                    </span>
                    <span class="author-badge">
                        <i class="fas fa-user-circle"></i>
                        By Maria Johnson
                    </span>
                </div>
                
                <h1 class="text-4xl lg:text-6xl font-bold text-white leading-tight mb-4">
                    Santorini Sunsets & Secret Beaches
                </h1>
                
                <p class="text-2xl lg:text-3xl font-light text-white/90 mb-8">
                    Discovering Greece's Most Photographed Island
                </p>
                
                <div class="text-lg text-white/80 leading-relaxed space-y-4 mb-8">
                    <p>
                        Beyond the iconic blue domes and white buildings lies a world of hidden coves, 
                        local tavernas, and sunset spots known only to locals.
                    </p>
                    <p>
                        Join me as I explore the authentic side of Santorini, from volcanic beaches to 
                        family-owned vineyards producing unique Assyrtiko wine.
                    </p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="views/home.php" class="btn-primary inline-flex items-center justify-center">
                        <i class="fas fa-compass mr-3"></i>
                        Join TravelXperia
                    </a>
                    <a href="#" class="btn-secondary inline-flex items-center justify-center">
                        <i class="fas fa-book-open mr-3"></i>
                        Read Travel Story
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Slide 2: Japanese Alps Adventure -->
    <!-- <div class="slider-slide h-full w-full items-end justify-start bg-cover bg-center" 
         style="background-image: url('https://images.unsplash.com/photo-1526481280693-3bfa7568e0f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
        
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent"></div>
        
        <div class="relative container mx-auto px-6 max-w-6xl p-8 md:p-16 lg:p-24">
            <div class="lg:w-2/3">
                <div class="flex flex-wrap gap-3 mb-4">
                    <span class="travel-tag" style="background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);">
                        <i class="fas fa-mountain mr-2"></i>
                        Mountain Adventure
                    </span>
                    <span class="author-badge">
                        <i class="fas fa-user-circle"></i>
                        By Kenji Tanaka
                    </span>
                </div>
                
                <h1 class="text-4xl lg:text-6xl font-bold text-white leading-tight mb-4">
                    Hiking Japan's Sacred Alps
                </h1>
                
                <p class="text-2xl lg:text-3xl font-light text-white/90 mb-8">
                    Ancient Trails & Spiritual Journeys
                </p>
                
                <div class="text-lg text-white/80 leading-relaxed space-y-4 mb-8">
                    <p>
                        Follow the footsteps of ancient pilgrims through misty mountains, 
                        staying in traditional ryokans and soaking in natural hot springs.
                    </p>
                    <p>
                        Discover the perfect harmony of nature and spirituality in Japan's 
                        Northern Alps, where every trail tells a centuries-old story.
                    </p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="views/home.php" class="btn-primary inline-flex items-center justify-center">
                        <i class="fas fa-compass mr-3"></i>
                        Explore Destinations
                    </a>
                    <a href="#" class="btn-secondary inline-flex items-center justify-center">
                        <i class="fas fa-book-open mr-3"></i>
                        Read Travel Story
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Slide 3: Moroccan Desert Experience -->
    <!-- <div class="slider-slide h-full w-full items-end justify-start bg-cover bg-center" 
         style="background-image: url('https://images.unsplash.com/photo-1518709268805-4e9042af2176?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
        
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent"></div>

        <div class="relative container mx-auto px-6 max-w-6xl p-8 md:p-16 lg:p-24">
            <div class="lg:w-2/3">
                <div class="flex flex-wrap gap-3 mb-4">
                    <span class="travel-tag" style="background: linear-gradient(135deg, #ffd93d 0%, #ff9c2a 100%);">
                        <i class="fas fa-sun mr-2"></i>
                        Desert Expedition
                    </span>
                    <span class="author-badge">
                        <i class="fas fa-user-circle"></i>
                        By Ahmed Alami
                    </span>
                </div>
                
                <h1 class="text-4xl lg:text-6xl font-bold text-white leading-tight mb-4">
                    Sahara Nights & Berber Culture
                </h1>
                
                <p class="text-2xl lg:text-3xl font-light text-white/90 mb-8">
                    A Journey Through Morocco's Golden Dunes
                </p>
                
                <div class="text-lg text-white/80 leading-relaxed space-y-4 mb-8">
                    <p>
                        Ride camels through endless golden dunes, sleep under a blanket of stars, 
                        and share mint tea with nomadic Berber families.
                    </p>
                    <p>
                        Experience the magic of the Sahara Desert while learning ancient traditions 
                        that have been preserved for generations in this breathtaking landscape.
                    </p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="views/home.php" class="btn-primary inline-flex items-center justify-center">
                        <i class="fas fa-compass mr-3"></i>
                        Explore Destinations
                    </a>
                    <a href="#" class="btn-secondary inline-flex items-center justify-center">
                        <i class="fas fa-book-open mr-3"></i>
                        Read Travel Story
                    </a>
                </div>
            </div>
        </div>
    </div> --> 
    
    <!-- Slide 4: Bali Cultural Journey -->
    <div class="slider-slide h-full w-full items-end justify-start bg-cover bg-center" 
         style="background-image: linear-gradient(135deg, rgba(54, 52, 48, 0.4) 0%, rgba(62, 34, 16, 0.23) 100%), url('assets/images/landing2.jpg');">
        
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent"></div>

        <div class="relative container mx-auto px-6 max-w-6xl p-8 md:p-16 lg:p-24">
            <div class="lg:w-2/3">
                <div class="flex flex-wrap gap-3 mb-4">
                    <span class="travel-tag">
                        <i class="fas fa-spa mr-2"></i>
                        Cultural Retreat
                    </span>
                    <span class="author-badge">
                        <i class="fas fa-user-circle"></i>
                        By Lina Wang
                    </span>
                </div>
                
                <h1 class="text-4xl lg:text-6xl font-bold text-white leading-tight mb-4">
                    Bali's Spiritual Heartbeat
                </h1>
                
                <p class="text-2xl lg:text-3xl font-light text-white/90 mb-8">
                    Temples, Traditions & Tropical Bliss
                </p>
                
                <div class="text-lg text-white/80 leading-relaxed space-y-4 mb-8">
                    <p>
                        From ancient temple ceremonies in Ubud to surf breaks in Canggu, 
                        discover the perfect balance of spirituality and adventure.
                    </p>
                    <p>
                        Learn traditional Balinese crafts, practice yoga at sunrise, and 
                        experience the island's famous hospitality that keeps travelers returning.
                    </p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="views/home.php" class="btn-primary inline-flex items-center justify-center">
                        <i class="fas fa-compass mr-3"></i>
                        Join TravelXperia
                    </a>
                    <a href="#" class="btn-secondary inline-flex items-center justify-center">
                        <i class="fas fa-book-open mr-3"></i>
                        Read Travel Story
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="absolute bottom-8 left-0 right-0 flex justify-center space-x-3 z-20">
        <button class="slider-indicator w-3 h-3 rounded-full active bg-white shadow-lg" data-slide="0"></button>
        <button class="slider-indicator w-3 h-3 rounded-full bg-white/50 hover:bg-white/80 transition duration-300" data-slide="1"></button>
        <button class="slider-indicator w-3 h-3 rounded-full bg-white/50 hover:bg-white/80 transition duration-300" data-slide="2"></button>
        <button class="slider-indicator w-3 h-3 rounded-full bg-white/50 hover:bg-white/80 transition duration-300" data-slide="3"></button>
    </div>
    
    <button class="slider-prev absolute left-4 md:left-8 top-1/2 transform -translate-y-1/2 bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white/80 hover:text-white p-4 rounded-full z-20 transition duration-300 border border-white/20 hover:border-white/40">
        <i class="fas fa-chevron-left text-xl"></i>
    </button>
    <button class="slider-next absolute right-4 md:right-8 top-1/2 transform -translate-y-1/2 bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white/80 hover:text-white p-4 rounded-full z-20 transition duration-300 border border-white/20 hover:border-white/40">
        <i class="fas fa-chevron-right text-xl"></i>
    </button>

    <!-- Quick Stats Overlay -->
    
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.slider-slide');
        const indicators = document.querySelectorAll('.slider-indicator');
        const prevBtn = document.querySelector('.slider-prev');
        const nextBtn = document.querySelector('.slider-next');
        let currentSlide = 0;
        let slideInterval;
        
        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            
            indicators.forEach(indicator => {
                indicator.classList.remove('active', 'bg-white');
                indicator.classList.add('bg-white/50');
            });
            
            slides[index].classList.add('active');
            indicators[index].classList.add('active', 'bg-white');
            indicators[index].classList.remove('bg-white/50');
            
            currentSlide = index;
        }
        
        function nextSlide() {
            let nextIndex = (currentSlide + 1) % slides.length;
            showSlide(nextIndex);
        }
        
        function prevSlide() {
            let prevIndex = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(prevIndex);
        }
        
        function startSlider() {
            slideInterval = setInterval(nextSlide, 7000);
        }
        
        function stopSlider() {
            clearInterval(slideInterval);
        }
        
        nextBtn.addEventListener('click', function() {
            stopSlider();
            nextSlide();
            startSlider();
        });
        
        prevBtn.addEventListener('click', function() {
            stopSlider();
            prevSlide();
            startSlider();
        });
        
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', function() {
                stopSlider();
                showSlide(index);
                startSlider();
            });
        });
        
        const sliderContainer = document.querySelector('.fullpage-slider');
        sliderContainer.addEventListener('mouseenter', stopSlider);
        sliderContainer.addEventListener('mouseleave', startSlider);
        
        // Add keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowLeft') {
                stopSlider();
                prevSlide();
                startSlider();
            } else if (e.key === 'ArrowRight') {
                stopSlider();
                nextSlide();
                startSlider();
            }
        });
        
        startSlider();
    });
</script>
