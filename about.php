<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Dimple Star Transport</title>
    <link rel="icon" href="images/icon.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles matching the original design */
        .focus-ring:focus {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }
        
        .nav-link {
            transition: all 0.2s ease-in-out;
        }
        
        .nav-link:hover {
            transform: translateY(-1px);
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .info-card {
            transition: all 0.3s ease;
        }
        
        .info-card:hover {
            transform: translateY(-4px);
        }
        
        .fade-in {
            animation: fadeIn 0.8s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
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
                    <a href="about.php" class="nav-link text-blue-600 font-semibold px-3 py-2 rounded-lg bg-blue-50 focus-ring">About Us</a>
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
                <a href="about.php" class="block text-blue-600 font-semibold px-3 py-2 rounded-lg bg-blue-50 focus-ring">About Us</a>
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
            <div class="flex justify-between items-center text-sm">
                <div class="flex items-center space-x-4">
                    <span class="text-blue-200">
                        <?php include_once("php_includes/date_time.php"); ?>
                    </span>
                </div>
                <div class="flex items-center">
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
    </div>

    <!-- Main Content -->
    <main class="flex-1">
        <!-- Page Header -->
        <section class="hero-gradient py-16">
            <div class="container mx-auto px-4">
                <div class="text-center text-white">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 fade-in">About Us</h1>
                    <p class="text-xl opacity-90 max-w-2xl mx-auto fade-in">
                        Discover our journey, mission, and commitment to providing exceptional transportation services
                    </p>
                </div>
            </div>
        </section>

        <!-- About Content Section -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="max-w-6xl mx-auto">
                    
                    <!-- History Section -->
                    <div class="mb-16">
                        <div class="grid lg:grid-cols-2 gap-12 items-center">
                            <div class="fade-in">
                                <img src="images/oldbus.jpg" alt="Historical photo of Dimple Star Transport" 
                                     class="w-full h-auto rounded-2xl shadow-lg object-cover">
                                <div class="mt-4 bg-blue-50 rounded-xl p-4">
                                    <div class="facebook-like">
                                        <?php include_once("php_includes/fblike.php"); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="fade-in">
                                <h2 class="text-3xl font-bold text-gray-900 mb-6 flex items-center">
                                    <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Our History
                                </h2>
                                <div class="prose prose-lg text-gray-700 leading-relaxed">
                                    <div class="bg-gray-50 rounded-xl p-6 mb-6">
                                        <p class="text-sm text-blue-600 font-semibold mb-2">October 16, 1993</p>
                                        <p class="mb-4">
                                            Photo taken on October 16, 1993. Napat Transit (now Dimple Star Transport) NVR-963 
                                            (fleet No 800) going to Alabang and jeepneys under the Light Rail Line in Taft Ave near 
                                            United Nations Avenue, Ermita, Manila, Philippines.
                                        </p>
                                    </div>
                                    <div class="bg-blue-50 rounded-xl p-6">
                                        <p class="text-sm text-blue-600 font-semibold mb-2">May 2004</p>
                                        <p>
                                            Year 2004 of May changes has been made, Napat Transit became <strong>Dimple Star Transport</strong>.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mission & Vision Section -->
                    <div class="mb-16">
                        <div class="text-center mb-12">
                            <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Mission & Vision</h2>
                            <p class="text-gray-600 max-w-2xl mx-auto">
                                Guiding principles that drive our commitment to excellence in transportation services
                            </p>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-8">
                            <!-- Mission Card -->
                            <div class="info-card bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-8 shadow-lg">
                                <div class="text-center mb-6">
                                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Mission</h3>
                                </div>
                                <p class="text-gray-700 text-center leading-relaxed text-lg">
                                    To provide superior transport service to Metro Manila and Mindoro Province commuters.
                                </p>
                            </div>
                            
                            <!-- Vision Card -->
                            <div class="info-card bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-8 shadow-lg">
                                <div class="text-center mb-6">
                                    <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Vision</h3>
                                </div>
                                <p class="text-gray-700 text-center leading-relaxed text-lg">
                                    To lead the bus transport industry through its innovation service to the riding public.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Features Section -->
                    <div class="grid md:grid-cols-3 gap-8">
                        <div class="info-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">Reliable Service</h4>
                                <p class="text-gray-600 text-sm">Over 30 years of trusted transportation experience</p>
                            </div>
                        </div>
                        
                        <div class="info-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">Customer Focus</h4>
                                <p class="text-gray-600 text-sm">Dedicated to superior passenger experience</p>
                            </div>
                        </div>
                        
                        <div class="info-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">Innovation</h4>
                                <p class="text-gray-600 text-sm">Leading through innovative transport solutions</p>
                            </div>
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
        
        // Add scroll animation
        const observeElements = document.querySelectorAll('.fade-in');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        
        observeElements.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            observer.observe(el);
        });
    </script>
</body>
</html>