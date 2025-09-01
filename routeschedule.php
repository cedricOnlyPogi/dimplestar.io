<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Routes & Schedules - Dimple Star Transport</title>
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
        
        /* Table hover effects */
        .schedule-row {
            transition: all 0.3s ease;
        }
        
        .schedule-row:hover {
            background-color: rgba(59, 130, 246, 0.05);
            transform: translateX(4px);
        }
        
        /* Route image styling */
        .route-image {
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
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
                    <a href="routeschedule.php" class="nav-link text-blue-600 font-semibold px-3 py-2 rounded-lg bg-blue-50 focus-ring">Routes / Schedules</a>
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
                <a href="routeschedule.php" class="block text-blue-600 font-semibold px-3 py-2 rounded-lg bg-blue-50 focus-ring">Routes / Schedules</a>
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
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 fade-in">Routes & Schedules</h1>
                    <p class="text-xl opacity-90 max-w-2xl mx-auto fade-in">
                        Plan your journey with our comprehensive schedule and route information
                    </p>
                </div>
            </div>
        </section>

        <!-- Routes Content Section -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="max-w-6xl mx-auto">
                    
                    <!-- Route Map -->
                    <div class="mb-16 fade-in">
                        <div class="text-center mb-8">
                            <h2 class="text-3xl font-bold text-gray-900 mb-4">Route Map</h2>
                            <p class="text-gray-600">Visual overview of our service routes</p>
                        </div>
                        <div class="flex justify-center">
                            <img src="images/route.png" alt="Route Map" class="route-image max-w-full h-auto">
                        </div>
                    </div>

                    <!-- Important Notice -->
                    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mb-12 fade-in">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-blue-900 mb-2">Important Note</h3>
                                <p class="text-blue-800 text-lg">All trips are vice versa - buses operate in both directions on all routes.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Schedule Table -->
                    <div class="fade-in">
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-6">
                                <h2 class="text-2xl font-bold flex items-center">
                                    <svg class="w-7 h-7 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Regular Schedule
                                </h2>
                                <p class="text-blue-100 mt-2">Daily departure times from all terminals</p>
                            </div>
                            
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="text-left py-4 px-6 font-semibold text-gray-900 border-b border-gray-200">
                                                <div class="flex items-center">
                                                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    </svg>
                                                    Origin Terminal
                                                </div>
                                            </th>
                                            <th class="text-left py-4 px-6 font-semibold text-gray-900 border-b border-gray-200">
                                                <div class="flex items-center">
                                                    <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Departure Times
                                                </div>
                                            </th>
                                            <th class="text-left py-4 px-6 font-semibold text-gray-900 border-b border-gray-200">
                                                <div class="flex items-center">
                                                    <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    </svg>
                                                    Destination
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="schedule-row border-b border-gray-100 hover:bg-blue-50">
                                            <td class="py-4 px-6">
                                                <div class="font-semibold text-gray-900">Ali Mall Cubao Terminal</div>
                                                <div class="text-sm text-gray-600">Quezon City</div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="flex flex-wrap gap-2">
                                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">9:00 AM</span>
                                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">10:00 AM</span>
                                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">1:00 PM</span>
                                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">4:00 PM</span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="font-semibold text-gray-900">San Jose</div>
                                                <div class="text-sm text-gray-600">Occidental Mindoro</div>
                                            </td>
                                        </tr>
                                        <tr class="schedule-row border-b border-gray-100 hover:bg-green-50">
                                            <td class="py-4 px-6">
                                                <div class="font-semibold text-gray-900">Alabang Terminal</div>
                                                <div class="text-sm text-gray-600">Muntinlupa</div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="flex flex-wrap gap-2">
                                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">6:00 AM</span>
                                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">7:00 AM</span>
                                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">2:00 PM</span>
                                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">6:00 PM</span>
                                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">10:00 PM</span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="font-semibold text-gray-900">San Jose</div>
                                                <div class="text-sm text-gray-600">Occidental Mindoro</div>
                                            </td>
                                        </tr>
                                        <tr class="schedule-row border-b border-gray-100 hover:bg-purple-50">
                                            <td class="py-4 px-6">
                                                <div class="font-semibold text-gray-900">Cabuyao Terminal</div>
                                                <div class="text-sm text-gray-600">Laguna</div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="flex flex-wrap gap-2">
                                                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">8:00 AM</span>
                                                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">9:00 AM</span>
                                                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">4:00 PM</span>
                                                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">8:00 PM</span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="font-semibold text-gray-900">San Jose</div>
                                                <div class="text-sm text-gray-600">Occidental Mindoro</div>
                                            </td>
                                        </tr>
                                        <tr class="schedule-row border-b border-gray-100 hover:bg-yellow-50">
                                            <td class="py-4 px-6">
                                                <div class="font-semibold text-gray-900">Espana Terminal</div>
                                                <div class="text-sm text-gray-600">Manila</div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="flex flex-wrap gap-2">
                                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">4:30 AM</span>
                                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">5:30 AM</span>
                                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">12:00 PM</span>
                                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">4:00 PM</span>
                                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">8:00 PM</span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="font-semibold text-gray-900">San Jose</div>
                                                <div class="text-sm text-gray-600">Occidental Mindoro</div>
                                            </td>
                                        </tr>
                                        <tr class="schedule-row border-b border-gray-100 hover:bg-indigo-50">
                                            <td class="py-4 px-6">
                                                <div class="font-semibold text-gray-900">San Lazaro Terminal</div>
                                                <div class="text-sm text-gray-600">Manila</div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="flex flex-wrap gap-2">
                                                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium">3:00 AM</span>
                                                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium">4:30 AM</span>
                                                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium">11:00 AM</span>
                                                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium">3:00 PM</span>
                                                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium">7:00 PM</span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="font-semibold text-gray-900">San Jose</div>
                                                <div class="text-sm text-gray-600">Occidental Mindoro</div>
                                            </td>
                                        </tr>
                                        <tr class="schedule-row hover:bg-pink-50">
                                            <td class="py-4 px-6">
                                                <div class="font-semibold text-gray-900">Pasay Terminal</div>
                                                <div class="text-sm text-gray-600">Pasay City</div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="flex flex-wrap gap-2">
                                                    <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm font-medium">5:00 AM</span>
                                                    <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm font-medium">6:00 AM</span>
                                                    <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm font-medium">1:00 PM</span>
                                                    <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm font-medium">3:00 PM</span>
                                                </div>
                                            </td>
                                            <td class="py-4 px-6">
                                                <div class="font-semibold text-gray-900">San Jose</div>
                                                <div class="text-sm text-gray-600">Occidental Mindoro</div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information Cards -->
                    <div class="grid md:grid-cols-3 gap-8 mt-16">
                        <div class="info-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">Daily Service</h4>
                                <p class="text-gray-600 text-sm">Regular schedules every day of the week</p>
                            </div>
                        </div>
                        
                        <div class="info-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">On-Time Departure</h4>
                                <p class="text-gray-600 text-sm">Punctual service you can rely on</p>
                            </div>
                        </div>
                        
                        <div class="info-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">Two-Way Travel</h4>
                                <p class="text-gray-600 text-sm">All routes operate in both directions</p>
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