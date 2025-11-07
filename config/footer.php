<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThoughtRipple | Resources for Innovators</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .site-footer
        {
            background-color: #5d1c10ff;
            padding:45px 0 20px;
            font-size:15px;
            line-height:24px;
            color: #ffffffae;
        }
        .site-footer hr
        {
            border-top-color:#bbb;
            opacity:0.5
        }
        .site-footer hr.small
        {
            margin:20px 0
        }
        .site-footer h6
        {
        color:#fff;
        font-size:16px;
        text-transform:uppercase;
        margin-top:5px;
        letter-spacing:2px
        }
        .site-footer a
        {
        color: #ffffffae;
        }
        .site-footer a:hover
        {
        color:#3366cc;
        text-decoration:none;
        }
        .footer-links
        {
        padding-left:0;
        list-style:none
        }
        .footer-links li
        {
        display:block
        }
        .footer-links a
        {
        color:#ffffffae;
        }
        .footer-links a:active,.footer-links a:focus,.footer-links a:hover
        {
        color:#3366cc;
        text-decoration:none;
        }
        .footer-links.inline li
        {
        display:inline-block
        }
        .site-footer .social-icons
        {
        text-align:right
        }
        .site-footer .social-icons a
        {
        width:40px;
        height:40px;
        line-height:40px;
        margin-left:6px;
        margin-right:0;
        border-radius:100%;
        background-color:#33353d;
        }
        .copyright-text
        {
        margin:0
        }
        @media (max-width:991px)
        {
        .site-footer [class^=col-]
        {
            margin-bottom:30px
        }
        }
        @media (max-width:767px)
        {
        .site-footer
        {
            padding-bottom:0
        }
        .site-footer .copyright-text,.site-footer .social-icons
        {
            text-align:center
        }
        }
        .social-icons
        {
        padding-left:0;
        margin-bottom:0;
        list-style:none
        }
        .social-icons li
        {
        display:inline-block;
        margin-bottom:4px
        }
        .social-icons li.title
        {
        margin-right:15px;
        text-transform:uppercase;
        color:#96a2b2;
        font-weight:700;
        font-size:13px
        }
        .social-icons a{
        background-color:#eceeef;
        color:#818a91;
        font-size:16px;
        display:inline-block;
        line-height:44px;
        width:44px;
        height:44px;
        text-align:center;
        margin-right:8px;
        border-radius:100%;
        -webkit-transition:all .2s linear;
        -o-transition:all .2s linear;
        transition:all .2s linear
        }
        .social-icons a:active,.social-icons a:focus,.social-icons a:hover
        {
        color:#fff;
        background-color:#29aafe
        }
        .social-icons.size-sm a
        {
        line-height:34px;
        height:34px;
        width:34px;
        font-size:14px
        }
        .social-icons a.facebook:hover
        {
        background-color:#3b5998
        }
        .social-icons a.twitter:hover
        {
        background-color:#00aced
        }
        .social-icons a.linkedin:hover
        {
        background-color:#007bb6
        }
        .social-icons a.dribbble:hover
        {
        background-color:#ea4c89
        }
        @media (max-width:767px)
        {
        .social-icons li.title
        {
            display:block;
            margin-right:0;
            font-weight:600
        }
        }
    </style>
</head>
<body>
<?php
// Footer section of the website
?>

<!-- New Themed Footer -->
<footer class="site-footer text-gray-400">
    <div class="container max-w-9xl mx-auto px-20 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Column 1: About & Logo -->
            <div class="md:col-span-1">
                <a href="/" class="flex items-center mb-4">
                    <!-- Make sure you have a logo at this path -->
                    <img src="../assets/images/logo3.png" alt="TravelXperia Logo" class="h-10 mb-3" style="width: 250px; height: auto;">
                </a>
                <p class="text-sm leading-relaxed">
                    A global community for travelers to share the authentic moments, unexpected detours, and personal journeys that define our adventures.
                </p>
            </div>

            <!-- Column 2: Quick Links -->
            <div>
                <h6 class="font-semibold text-white uppercase tracking-wider mb-4">Quick Links</h6>
                <ul class="space-y-2">
                    <li><a href="/" class="hover:text-white transition-colors duration-200">Home</a></li>
                    <li><a href="/views/about.php" class="hover:text-white transition-colors duration-200">About Us</a></li>
                    <li><a href="/views/blogs.php" class="hover:text-white transition-colors duration-200">All Stories</a></li>
                    <li><a href="/views/new.php" class="hover:text-white transition-colors duration-200">Create a Story</a></li>
                </ul>
            </div>

            <!-- Column 3: Legal & Social -->
            <div>
                <h6 class="font-semibold text-white uppercase tracking-wider mb-4">Connect</h6>
                <ul class="space-y-2 mb-6">
                    <li><a href="#" class="hover:text-white transition-colors duration-200">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-white transition-colors duration-200">Contact Us</a></li>
                </ul>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 flex items-center justify-center bg-white rounded-full hover:bg-blue-600 transition-colors duration-200" title="Facebook">
                        <i class="fab fa-facebook-f text-yellow-500"></i>
                    </a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center bg-white rounded-full hover:bg-sky-500 transition-colors duration-200" title="Twitter">
                        <i class="fab fa-twitter text-yellow-500"></i>
                    </a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center bg-white rounded-full hover:bg-pink-500 transition-colors duration-200" title="Dribbble">
                        <i class="fab fa-dribbble text-yellow-500"></i>
                    </a>
                    <a href="#" class="w-10 h-10 flex items-center justify-center bg-white rounded-full hover:bg-blue-700 transition-colors duration-200" title="LinkedIn">
                        <i class="fab fa-linkedin-in text-yellow-500"></i>
                    </a>
                </div>
            </div>

        </div>

        <!-- Bottom Bar -->
        <div class="mt-12 pt-8 border-t border-white text-center">
            <p class="text-sm">&copy; <?= date('Y') ?> TravelXperia. All Rights Reserved. A platform for storytellers.</p>
        </div>
    </div>
</footer>

<!-- Page Loader Script (from previous step, keep this) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loader = document.getElementById('page-loader');
    if (!loader) return;

    // 1. Hide loader once the page is fully loaded
    window.addEventListener('load', () => {
        loader.style.opacity = '0';
        setTimeout(() => {
            loader.style.display = 'none';
        }, 500);
    });

    // 2. Show loader when navigating away from the page
    document.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            const target = this.getAttribute('target');
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || target === '_blank' || this.hostname !== window.location.hostname || this.hasAttribute('download')) {
                return;
            }
            loader.style.display = 'flex';
            setTimeout(() => {
                loader.style.opacity = '1';
            }, 10);
        });
    });

    // 3. Handle back/forward browser navigation
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            loader.style.opacity = '0';
            loader.style.display = 'none';
        }
    });

    // --- NEW: Intersection Observer for Animations ---
    const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Find all elements with the trigger class and observe them
    document.querySelectorAll('.animate-fadeInUp').forEach(element => {
        element.classList.add('animation-target');
        observer.observe(element);
    });
});
</script>

</body>
</html>