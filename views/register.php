<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Travel Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .register-container {
            min-height: 100vh;
            max-height: 100vh;
            overflow: hidden;
            background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(102, 126, 234, 0.6);
        }

        .form-input {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(15px);
            transition: all 0.3s ease;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .form-input:focus {
            background: rgba(255, 255, 255, 0.95);
            border-color: rgba(102, 126, 234, 0.6);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
            transform: translateY(-1px);
        }

        .travel-icon {
            background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
            color: white;
            border-radius: 50%;
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .image-overlay {
            background: linear-gradient(135deg, rgba(93, 16, 32, 0.2) 0%, rgba(151, 86, 12, 0.2) 100%);
        }

        .password-strength {
            height: 3px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }

        .floating-element {
            animation: float 6s ease-in-out infinite;
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            transition: all 0.3s ease;
            padding: 12px;
        }

        .feature-item:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
        }

        /* Compact layout adjustments */
        .compact-form {
            gap: 0.75rem;
        }

        .compact-features {
            gap: 0.5rem;
        }

        .compact-stats {
            gap: 1rem;
        }
    </style>
</head>
<body class="register-container">
<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$old = $_SESSION['old'] ?? ['username' => '', 'email' => ''];
$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
// clear flashes so they don't persist
unset($_SESSION['error'], $_SESSION['success'], $_SESSION['old']);
?>
    <main class="min-h-screen max-h-screen flex">
        <div class="w-full lg:w-1/2 flex items-center justify-center p-4 lg:p-6">
            <div class="glass-card p-6 w-full max-w-md">
                <!-- Flash messages -->
                <?php if ($error): ?>
                    <div class="p-3 mb-4 rounded text-sm" style="background:#7f1d1d;color:#ffe4e6;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="p-3 mb-4 rounded text-sm" style="background:#064e3b;color:#d1fae5;">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <!-- Header -->
                <div class="text-center mb-6">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Join Our Community</h1>
                    <p class="text-gray-600 text-sm">Start your travel journey with us today</p>
                </div>

                <!-- Register Form -->
                <form action="../src/auth/register_action.php" method="POST" class="space-y-4 compact-form">
                    <!-- Username Field -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-user mr-2 text-yellow-500"></i>
                            Username
                        </label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            required 
                            class="form-input w-full px-3 py-2 rounded-lg focus:outline-none transition-all duration-300 text-sm"
                            placeholder="Choose a username"
                            value="<?php echo htmlspecialchars($old['username'] ?? ''); ?>"
                        />
                    </div>

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-envelope mr-2 text-yellow-500"></i>
                            Email Address
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required 
                            class="form-input w-full px-3 py-2 rounded-lg focus:outline-none transition-all duration-300 text-sm"
                            placeholder="Enter your email"
                            value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>"
                        />
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-lock mr-2 text-yellow-500"></i>
                            Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required 
                            class="form-input w-full px-3 py-2 rounded-lg focus:outline-none transition-all duration-300 text-sm"
                            placeholder="Create a strong password"
                        />
                        <div class="mt-1 grid grid-cols-4 gap-1">
                            <div class="password-strength bg-gray-200" id="strength-1"></div>
                            <div class="password-strength bg-gray-200" id="strength-2"></div>
                            <div class="password-strength bg-gray-200" id="strength-3"></div>
                            <div class="password-strength bg-gray-200" id="strength-4"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Use 8+ characters with mix of letters, numbers & symbols</p>
                    </div>

                    <!-- Confirm Password Field -->
                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-lock mr-2 text-yellow-500"></i>
                            Confirm Password
                        </label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            required 
                            class="form-input w-full px-3 py-2 rounded-lg focus:outline-none transition-all duration-300 text-sm"
                            placeholder="Confirm your password"
                        />
                    </div>

                    <!-- Terms Agreement -->
                    <div class="flex items-start space-x-2 text-xs">
                        <input 
                            type="checkbox" 
                            id="terms" 
                            name="terms" 
                            required
                            class="mt-0.5 rounded border-gray-300 text-purple-500 focus:ring-purple-500"
                        />
                        <label for="terms" class="text-gray-600">
                            I agree to the 
                            <a href="#" class="text-yellow-500 hover:text-yellow-600 font-medium">Terms</a>
                            and 
                            <a href="#" class="text-yellow-500 hover:text-yellow-600 font-medium">Privacy Policy</a>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="btn-primary w-full py-2 rounded-lg font-semibold text-base transition-all duration-300 flex items-center justify-center mt-2"
                    >
                        <i class="fas fa-user-plus mr-2"></i>
                        Create Your Account
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-4">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-xs">
                        <span class="px-2 bg-white text-gray-500">Already a member?</span>
                    </div>
                </div>

                <!-- Login Link -->
                <div class="text-center">
                    <a 
                        href="login.php" 
                        class="inline-flex items-center justify-center w-full py-2 border border-gray-300 rounded-lg text-gray-700 font-semibold text-sm hover:bg-gray-50 transition-all duration-300"
                    >
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Sign In to Your Account
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Side - Travel Image -->
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">
            <div 
                class="absolute inset-0 bg-cover bg-center bg-no-repeat"
                style="background-image: linear-gradient(135deg, rgba(54, 52, 48, 0.4) 0%, rgba(62, 34, 16, 0.23) 100%), url('https://images.unsplash.com/photo-1469474968028-56623f02e42e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');"
            >
                <div class="absolute inset-0 image-overlay"></div>
            </div>
            
            <!-- Content Overlay -->
            <div class="relative z-10 flex flex-col justify-between p-6 text-white w-full">
                <!-- Top Content -->
                <div class="floating-element">
                    <h1 class="text-3xl lg:text-4xl font-bold leading-tight mb-3">
                        Start Your<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-300 to-yellow-300">
                            Travel Story
                        </span>
                    </h1>
                    <p class="text-lg text-white/90 leading-relaxed">
                        Join our community of explorers and share your adventures with the world.
                    </p>
                </div>

                <!-- Features -->
                <div class="space-y-2 mt-4 compact-features">
                    <div class="feature-item">
                        <div class="flex items-center">
                            <i class="fas fa-map-marked-alt text-lg mr-3 text-green-300"></i>
                            <div>
                                <h3 class="font-semibold text-sm">Share Your Journeys</h3>
                                <p class="text-white/80 text-xs">Document and share your travel experiences</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="flex items-center">
                            <i class="fas fa-users text-lg mr-3 text-blue-300"></i>
                            <div>
                                <h3 class="font-semibold text-sm">Join Global Community</h3>
                                <p class="text-white/80 text-xs">Connect with travelers worldwide</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="flex items-center">
                            <i class="fas fa-compass text-lg mr-3 text-yellow-300"></i>
                            <div>
                                <h3 class="font-semibold text-sm">Discover Hidden Gems</h3>
                                <p class="text-white/80 text-xs">Find unique destinations and experiences</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 mt-4 compact-stats">
                    <div class="text-center">
                        <div class="text-xl font-bold mb-1">127+</div>
                        <div class="text-xs text-white/80">Countries</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl font-bold mb-1">2.4K</div>
                        <div class="text-xs text-white/80">Stories</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl font-bold mb-1">156+</div>
                        <div class="text-xs text-white/80">Cities</div>
                    </div>
                </div>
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
                    this.parentElement.classList.add('transform', 'scale-[1.02]');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('transform', 'scale-[1.02]');
                });
            });

            // Password strength indicator
            const passwordInput = document.getElementById('password');
            const strengthBars = [
                document.getElementById('strength-1'),
                document.getElementById('strength-2'),
                document.getElementById('strength-3'),
                document.getElementById('strength-4')
            ];

            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;

                // Length check
                if (password.length >= 8) strength++;
                // Contains numbers
                if (/\d/.test(password)) strength++;
                // Contains special characters
                if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength++;
                // Contains uppercase and lowercase
                if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;

                // Update strength bars
                strengthBars.forEach((bar, index) => {
                    if (index < strength) {
                        const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-500'];
                        bar.className = `password-strength ${colors[index]} transition-all duration-500`;
                    } else {
                        bar.className = 'password-strength bg-gray-200 transition-all duration-500';
                    }
                });
            });

            // Password confirmation check
            const confirmPassword = document.getElementById('confirm_password');
            confirmPassword.addEventListener('input', function() {
                const password = passwordInput.value;
                if (this.value !== password && this.value.length > 0) {
                    this.classList.add('border-red-300', 'bg-red-50');
                    this.classList.remove('form-input');
                } else {
                    this.classList.remove('border-red-300', 'bg-red-50');
                    this.classList.add('form-input');
                }
            });

            // Add loading state to submit button
            const form = document.querySelector('form');
            form.addEventListener('submit', function() {
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Creating Account...';
                submitBtn.disabled = true;
            });
        });
    </script>
</body>
</html>