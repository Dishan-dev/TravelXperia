

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Travel Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
            border: none;
            color: white;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.6);
        }

        .form-input {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(15px);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .form-input:focus {
            background: rgba(255, 255, 255, 0.95);
            border-color: rgba(102, 126, 234, 0.6);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
            transform: translateY(-2px);
        }

        .travel-icon {
            background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
            color: white;
            border-radius: 50%;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .image-overlay {
            background: #11182747;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .floating-element {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</head>
<body class="login-container">
    <main class="min-h-screen flex">
        <!-- Left Side - Travel Image -->
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">
            <div 
                class="absolute inset-0 bg-cover bg-center bg-no-repeat"
                style="background-image: linear-gradient(135deg, rgba(54, 52, 48, 0.4) 0%, rgba(62, 34, 16, 0.23) 100%), url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');"
            >
                <div class="absolute inset-0 image-overlay"></div>
            </div>
            
            <!-- Content Overlay -->
            <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full">
                <!-- Top Content -->
                <div class="floating-element">

                    <h1 class="text-4xl lg:text-5xl font-bold leading-tight mb-4">
                        Your Next<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-300 to-yellow-300">
                            Adventure Awaits
                        </span>
                    </h1>
                    <p class="text-xl text-white/90 leading-relaxed">
                        Join thousands of travelers sharing their stories and discovering hidden gems around the world.
                    </p>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 mt-8">
                    <div class="text-center">
                        <div class="text-2xl font-bold mb-1">127+</div>
                        <div class="text-sm text-white/80">Countries</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold mb-1">2.4K</div>
                        <div class="text-sm text-white/80">Stories</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold mb-1">156+</div>
                        <div class="text-sm text-white/80">Cities</div>
                    </div>
                </div>

                <!-- Testimonial -->
                <div class="mt-12 p-6 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20">
                    <p class="text-lg italic mb-4">
                        "This platform transformed how I document my travels. The community is amazing!"
                    </p>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-r from-red-500 to-yellow-500 rounded-full flex items-center justify-center text-white font-semibold mr-3">
                            SJ
                        </div>
                        <div>
                            <p class="font-semibold">Sarah Johnson</p>
                            <p class="text-sm text-white/80">Adventure Traveler</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
            <div class="glass-card p-8 w-full max-w-md">
                <!-- Header -->
                <div class="text-center mb-8">
          
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Welcome Back</h1>
                    <p class="text-gray-600">Sign in to continue your travel journey</p>
                </div>

                <!-- Login Form -->
                <form action="../src/auth/login_action.php" method="POST" class="space-y-6">
                    <!-- Username Field -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2 text-yellow-500"></i>
                            Username or Email
                        </label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            required 
                            class="form-input w-full px-4 py-3 rounded-xl focus:outline-none transition-all duration-300"
                            placeholder="Enter your username or email"
                        />
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-yellow-500"></i>
                            Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required 
                            class="form-input w-full px-4 py-3 rounded-xl focus:outline-none transition-all duration-300"
                            placeholder="Enter your password"
                        />
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center text-gray-600">
                            <input type="checkbox" class="rounded border-gray-300 text-purple-500 focus:ring-purple-500">
                            <span class="ml-2">Remember me</span>
                        </label>
                    
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="btn-primary w-full py-3 rounded-xl font-semibold text-lg transition-all duration-300 flex items-center justify-center"
                    >
                        <i class="fas fa-sign-in-alt mr-3"></i>
                        Sign In to Your Account
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">New to our community?</span>
                    </div>
                </div>

                <!-- Register Link -->
                <div class="text-center">
                    <a 
                        href="register.php" 
                        class="inline-flex items-center justify-center w-full py-3 border border-gray-300 rounded-xl text-gray-700 font-semibold hover:bg-gray-50 transition-all duration-300"
                    >
                        <i class="fas fa-user-plus mr-3"></i>
                        Create New Account
                    </a>
                </div>

                <!-- Quick Links -->
                
            </div>
        </div>
    </main>

    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-input');
            
            inputs.forEach(input => {
                // Add focus effects
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('transform', 'scale-105');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('transform', 'scale-105');
                });
            });

            // Add loading state to submit button
            const form = document.querySelector('form');
            form.addEventListener('submit', function() {
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Signing In...';
                submitBtn.disabled = true;
            });

            // Add parallax effect to background image
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const parallax = document.querySelector('.bg-cover');
                if (parallax) {
                    parallax.style.transform = `translateY(${scrolled * 0.5}px)`;
                }
            });
        });
    </script>

