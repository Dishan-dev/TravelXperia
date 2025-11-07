<?php
// Ensure session is started for auth functions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelXperia | Your Travel Stories</title>
    <link rel="icon" type="image/x-icon" href="assets/images/favico.png" width="50px">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom styles from your original file */
        body { margin: 0; padding: 0; overflow-x: hidden; font-family: sans-serif; }
        .glass-effect { backdrop-filter: blur(20px); background: rgba(255, 255, 255, 0.77); border: 1px solid rgba(255, 255, 255, 0.3); box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1); }
        .navbar-container { position: fixed; top: 1.5rem; left: 1.5rem; right: 1.5rem; z-index: 1000; transition: all 0.3s ease; }
        .btn-book-demo { background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%); color: white; box-shadow: 0 4px 15px rgba(242, 58, 101, 0.4); transition: all 0.3s ease; }
        .btn-book-demo:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(242, 147, 58, 0.6); }
        .btn-login { color: #4a5568; border: 1px solid rgba(74, 85, 104, 0.2); transition: all 0.3s ease; }
        .btn-login:hover { background-color: rgba(177, 134, 41, 0.05); transform: translateY(-1px); }
        .nav-link { position: relative; transition: color 0.3s ease; }
        .nav-link:hover { color: #533a18ff; }
        .nav-link::after { content: ''; position: absolute; bottom: -5px; left: 0; width: 0; height: 2px; background: linear-gradient(135deg, #5d1020ff 0%, #673a40ff 100%); transition: width 0.3s ease; }
        .nav-link:hover::after { width: 100%; }
    </style>
</head>
<body class="font-sans">
    <!-- Page Loader -->


    <!-- Navbar Container -->
    <div class="navbar-container" id="navbar">
        <nav class="flex justify-between items-center max-w-7xl mx-auto px-4">
            <!-- Left Section: Logo -->
            <div class="glass-effect rounded-full px-6 flex items-center h-12">
                <a href="/blog/views/home.php">
                    <img src="/blog/assets/images/logo1.png" alt="TravelXperia Logo" width="150px">
                </a>
            </div>

            <!-- Center Section: Navigation Links (Desktop) -->
            <div class="glass-effect rounded-full px-8 py-3 hidden md:flex items-center space-x-8 mx-4 h-12 space-between">
                <a href="/blog/views/home.php" class="nav-link text-gray-700 font-medium whitespace-nowrap">Home</a>
                <a href="/blog/views/blogs.php" class="nav-link text-gray-700 font-medium whitespace-nowrap">Stories</a>
                <a href="/blog/views/about.php" class="nav-link text-gray-700 font-medium whitespace-nowrap">About</a>
                <a href="/blog/views/new.php" class="btn-book-demo px-5 py-2 rounded-full text-sm font-semibold whitespace-nowrap">
                    Write a Story <i class="fas fa-pen-nib ml-2"></i>
                </a>
            </div>

            <!-- Right Section: Auth (Desktop) & Mobile Menu Button -->
            <div class="glass-effect rounded-full px-6 py-3 flex items-center space-x-4 h-12">
                <?php if (is_logged_in()): ?>
                    <div class="hidden md:flex items-center space-x-4">
                        <span class="text-sm text-gray-700 whitespace-nowrap">Hi, <?= htmlspecialchars(current_username() ?? 'User') ?></span>
                        <a href="/blog/src/auth/logout.php" class="btn-login px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap">
                            Logout <i class="fas fa-sign-out-alt ml-1"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <a href="/blog/views/register.php" class="nav-link text-gray-700 font-medium hidden md:block whitespace-nowrap">New Account</a>
                    <a href="/blog/views/login.php" class="btn-login px-5 py-2 rounded-full text-sm font-semibold hidden md:inline-flex items-center whitespace-nowrap">
                        Login <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                <?php endif; ?>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-600 p-2 rounded-lg hover:bg-gray-100 transition duration-300">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobile-menu" class="hidden md:hidden mt-2 glass-effect rounded-2xl p-4">
            <a href="/blog/views/home.php" class="block text-gray-700 font-medium py-2 px-4 rounded-lg hover:bg-yellow-200/50">Home</a>
            <a href="/blog/views/blogs.php" class="block text-gray-700 font-medium py-2 px-4 rounded-lg hover:bg-yellow-200/50">Stories</a>
            <a href="/blog/views/about.php" class="block text-gray-700 font-medium py-2 px-4 rounded-lg hover:bg-yellow-200/50">About</a>
            <hr class="my-2 border-gray-200">
            <?php if (is_logged_in()): ?>
                <a href="/blog/views/new.php" class="block text-gray-700 font-medium py-2 px-4 rounded-lg hover:bg-yellow-200/50">Write a Story</a>
                <a href="/blog/src/auth/logout.php" class="block text-gray-700 font-medium py-2 px-4 rounded-lg hover:bg-yellow-200/50">Logout</a>
            <?php else: ?>
                <a href="/blog/views/login.php" class="block text-gray-700 font-medium py-2 px-4 rounded-lg hover:bg-yellow-200/50">Login</a>
                <a href="/blog/views/register.php" class="block text-gray-700 font-medium py-2 px-4 rounded-lg hover:bg-yellow-200/50">New Account</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- The script is now outside the navbar container, but still inside the body -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            if (menuButton && mobileMenu) {
                menuButton.addEventListener('click', () => {
                    const isHidden = mobileMenu.classList.contains('hidden');
                    mobileMenu.classList.toggle('hidden', !isHidden);
                });
            }
        });
    </script>
</body>
</html>