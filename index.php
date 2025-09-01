<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dimple Star Transport</title>
    <link rel="icon" href="images/icon.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="slide/js/jquery.js"></script>
    <script src="slide/js/amazingslider.js"></script>
    <script src="slide/js/initslider-1.js"></script>
    <style>
        /* Custom styles for slider integration */
        #amazingslider-1 {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }
        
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
        
        /* Hero gradient */
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        /* Card hover effects */
        .info-card {
            transition: all 0.3s ease;
        }
        
        .info-card:hover {
            transform: translateY(-4px);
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
                    <a href="index.php" class="nav-link text-blue-600 font-semibold px-3 py-2 rounded-lg bg-blue-50 focus-ring">Home</a>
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
                <a href="index.php" class="block text-blue-600 font-semibold px-3 py-2 rounded-lg bg-blue-50 focus-ring">Home</a>
                <a href="about.php" class="block text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">About Us</a>
                <a href="terminal.php" class="block text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">Terminals</a>
                <a href="routeschedule.php" class="block text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">Routes / Schedules</a>
                <a href="contact.php" class="block text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg hover:bg-blue-50 focus-ring">Contact</a>
                <a href="book.php" class="block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus-ring">Book Now</a>
            </div>
        </div>
    </header>

    <!-- User Authentication Section -->
    <div class="bg-blue-600 text-white">
        <div class="container mx-auto px-4 py-2">
            <div class="flex justify-end items-center text-sm">
                <?php
                
                    if(isset($_SESSION['email'])){
                        $email = $_SESSION['email'];
                        echo "<span class='mr-4'>Welcome, " . htmlspecialchars($email) . "!</span>";
                        echo "<a href='logout.php' class='text-blue-200 hover:text-white underline focus-ring rounded px-2 py-1'>Logout</a>";
                    }
                    if(empty($email)){
                        echo "<a href='signlog.php' class='text-blue-200 hover:text-white underline focus-ring rounded px-2 py-1'>SignUp / Login</a>";
                    }
                ?>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1">
        <!-- Hero Section with Slider -->
        <section class="hero-gradient py-16">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto">
                    <div id="amazingslider-1" class="mb-8">
                        <ul class="amazingslider-slides" style="display:none;">
                            <li><img src="slide/images/b1.png" alt="Transport Service 1" class="w-full h-auto" /></li>
                            <li><img src="slide/images/b2.png" alt="Transport Service 2" class="w-full h-auto" /></li>
                            <li><img src="slide/images/b3.png" alt="Transport Service 3" class="w-full h-auto" /></li>
                            <li><img src="slide/images/b4.png" alt="Transport Service 4" class="w-full h-auto" /></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Information Section -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto">
                    <div class="text-center mb-12">
                        <h2 class="text-3xl font-bold text-gray-900 mb-4">Get in Touch</h2>
                        <p class="text-gray-600">Ready to travel with us? Contact us today!</p>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-8">
                        <!-- Contact Card -->
                        <div class="info-card bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-8 shadow-lg">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">Call Us</h3>
                                <p class="text-3xl font-bold text-blue-600 mb-2">0929 209 0712</p>
                                <p class="text-gray-600">Available 24/7 for your convenience</p>
                            </div>
                        </div>
                        
                        <!-- Location Card -->
                        <div class="info-card bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-8 shadow-lg">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-4">Visit Us</h3>
                                <div class="text-gray-600 space-y-1">
                                    <p class="font-medium">Block 1 lot 10, Southpoint Subd.</p>
                                    <p>Brgy Banay-Banay, Cabuyao, Laguna</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Date/Time Display -->
                    <div class="mt-12 text-center">
                        <div class="bg-gray-100 rounded-2xl p-6 inline-block">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Current Date & Time</h3>
                            <p class="text-gray-600 text-lg">
                                <?php include_once("php_includes/date_time.php"); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
        
        // Smooth scroll for internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>