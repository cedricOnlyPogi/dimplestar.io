<?php
    session_start();
    // Get message from URL if exists
    $message = isset($_GET['message']) ? $_GET['message'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up / Login - Dimple Star Transport</title>
    <link rel="icon" href="images/icon.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Focus styles */
        .focus-ring:focus {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }
        
        /* Smooth transitions */
        .nav-link {
            transition: all 0.2s ease-in-out;
        }
        
        .nav-link:hover {
            transform: translateY(-1px);
        }
        
        /* Form animations */
        .form-container {
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Tab transition */
        .tab-content {
            transition: all 0.3s ease-in-out;
        }
        
        /* Input focus effects */
        .form-input {
            transition: all 0.2s ease;
        }
        
        .form-input:focus {
            transform: translateY(-1px);
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.1);
        }
        
        /* Button hover effects */
        .btn-primary {
            transition: all 0.2s ease;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.3);
        }
        
        /* Alert animations */
        .alert {
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="index.php" class="focus-ring rounded-lg">
                        <img src="images/logo.png" alt="Dimple Star Transport" class="h-12 w-auto">
                    </a>
                </div>
                
                <!-- Navigation -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="index.php" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">Home</a>
                    <a href="about.php" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">About Us</a>
                    <a href="terminal.php" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">Terminals</a>
                    <a href="routeschedule.php" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">Routes / Schedules</a>
                    <a href="contact.php" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">Contact</a>
                    <a href="book.php" class="nav-link bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus-ring">Book Now</a>
                </nav>
                
                <!-- Mobile menu button -->
                <button class="md:hidden p-2 rounded-lg hover:bg-gray-100 focus-ring" onclick="toggleMobileMenu()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile Navigation -->
            <div id="mobileMenu" class="hidden md:hidden pb-4 space-y-2">
                <a href="index.php" class="block text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">Home</a>
                <a href="about.php" class="block text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">About Us</a>
                <a href="terminal.php" class="block text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">Terminals</a>
                <a href="routeschedule.php" class="block text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">Routes / Schedules</a>
                <a href="contact.php" class="block text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">Contact</a>
                <a href="book.php" class="block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus-ring">Book Now</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-md mx-auto">
                
                <!-- Page Title -->
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome Back</h1>
                    <p class="text-gray-600">Sign in to your account or create a new one</p>
                </div>

                <!-- Alert Message -->
                <?php if (!empty($message)): ?>
                <div class="alert bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Form Container -->
                <div class="form-container bg-white rounded-2xl shadow-xl p-8">
                    
                    <!-- Tab Navigation -->
                    <div class="flex mb-8 bg-gray-100 rounded-lg p-1">
                        <button id="loginTab" class="flex-1 py-2 px-4 text-sm font-medium rounded-md transition-all duration-200 bg-white text-blue-600 shadow-sm" onclick="showLogin()">
                            Sign In
                        </button>
                        <button id="signupTab" class="flex-1 py-2 px-4 text-sm font-medium rounded-md transition-all duration-200 text-gray-500 hover:text-gray-700" onclick="showSignup()">
                            Sign Up
                        </button>
                    </div>

                    <!-- Login Form -->
                    <div id="loginForm" class="tab-content">
                        <form action="login.php" method="POST" class="space-y-6">
                            <div>
                                <label for="login_email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="email" id="login_email" name="login_email" required 
                                       class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label for="login_password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                <input type="password" id="login_password" name="login_password" required 
                                       class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <button type="submit" class="btn-primary w-full py-3 px-4 text-white font-semibold rounded-lg focus-ring">
                                Sign In
                            </button>
                        </form>
                    </div>

                    <!-- Signup Form -->
                    <div id="signupForm" class="tab-content hidden">
                        <form action="signup.php" method="POST" class="space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="firstname" class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                    <input type="text" id="firstname" name="firstname" required 
                                           class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label for="lastname" class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                    <input type="text" id="lastname" name="lastname" required 
                                           class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                            </div>
                            
                            <div>
                                <label for="signup_email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="email" id="signup_email" name="signup_email" required 
                                       class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" id="phone" name="phone" required 
                                       class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label for="signup_password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                <input type="password" id="signup_password" name="signup_password" required 
                                       class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" required 
                                       class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <button type="submit" class="btn-primary w-full py-3 px-4 text-white font-semibold rounded-lg focus-ring">
                                Create Account
                            </button>
                        </form>
                    </div>

                    <!-- Additional Links -->
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            Need help? <a href="contact.php" class="text-blue-600 hover:text-blue-700 font-medium">Contact Support</a>
                        </p>
                    </div>
                </div>

                <!-- Bottom Info -->
                <div class="mt-8 text-center">
                    <p class="text-gray-500 text-sm">
                        By signing in, you agree to our terms of service and privacy policy.
                    </p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <div class="mb-6">
                    <img src="images/footer-logo.jpg" alt="Dimple Star Transport" class="h-16 mx-auto">
                </div>
                <p class="text-gray-400">&copy; Dimple Star Transport. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            mobileMenu.classList.toggle('hidden');
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobileMenu');
            const menuButton = event.target.closest('button');
            
            if (!menuButton && !mobileMenu.contains(event.target)) {
                mobileMenu.classList.add('hidden');
            }
        });

        // Tab switching functions
        function showLogin() {
            document.getElementById('loginForm').classList.remove('hidden');
            document.getElementById('signupForm').classList.add('hidden');
            
            // Update tab styling
            document.getElementById('loginTab').classList.add('bg-white', 'text-blue-600', 'shadow-sm');
            document.getElementById('loginTab').classList.remove('text-gray-500');
            document.getElementById('signupTab').classList.remove('bg-white', 'text-blue-600', 'shadow-sm');
            document.getElementById('signupTab').classList.add('text-gray-500');
        }

        function showSignup() {
            document.getElementById('signupForm').classList.remove('hidden');
            document.getElementById('loginForm').classList.add('hidden');
            
            // Update tab styling
            document.getElementById('signupTab').classList.add('bg-white', 'text-blue-600', 'shadow-sm');
            document.getElementById('signupTab').classList.remove('text-gray-500');
            document.getElementById('loginTab').classList.remove('bg-white', 'text-blue-600', 'shadow-sm');
            document.getElementById('loginTab').classList.add('text-gray-500');
        }

        // Form validation
        document.getElementById('signupForm').addEventListener('submit', function(e) {
            const password = document.getElementById('signup_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
            }
        });

        // Enhanced form interactions
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
    </script>
</body>
</html>