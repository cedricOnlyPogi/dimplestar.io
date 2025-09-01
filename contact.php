<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Dimple Star Transport</title>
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
        
        /* Form input styling */
        .form-input {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
        }
        
        .form-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        /* Submit button animation */
        .submit-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        .submit-btn:hover {
            background: #ECBD2F;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(236, 189, 47, 0.3);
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
                    <a href="contact.php" class="nav-link text-blue-600 font-semibold px-3 py-2 rounded-lg bg-blue-50 focus-ring">Contact</a>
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
                <a href="contact.php" class="block text-blue-600 font-semibold px-3 py-2 rounded-lg bg-blue-50 focus-ring">Contact</a>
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
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 fade-in">Contact Us</h1>
                    <p class="text-xl opacity-90 max-w-2xl mx-auto fade-in">
                        Get in touch with us for inquiries, bookings, or feedback
                    </p>
                </div>
            </div>
        </section>

        <!-- Contact Content Section -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="max-w-6xl mx-auto">
                    
                    <!-- Contact Information & Form Grid -->
                    <div class="grid lg:grid-cols-2 gap-12">
                        
                        <!-- Contact Information -->
                        <div class="fade-in">
                            <div class="info-card bg-gradient-to-br from-blue-50 to-indigo-50 rounded-3xl p-8 shadow-lg">
                                <div class="mb-8">
                                    <h2 class="text-3xl font-bold text-gray-900 mb-6 flex items-center">
                                        <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        Get in Touch
                                    </h2>
                                </div>
                                
                                <!-- Company Information -->
                                <div class="space-y-6">
                                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                                        <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                                            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                            </svg>
                                            Company Details
                                        </h3>
                                        <div class="space-y-3 text-gray-700">
                                            <p class="font-bold text-lg text-blue-600">Dimple Star Transport</p>
                                            <div class="flex items-start space-x-3">
                                                <svg class="w-5 h-5 text-gray-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                <div>
                                                    <p>Block 1 lot 10, Southpoint Subd.</p>
                                                    <p>Brgy Banay-Banay, Cabuyao, Laguna</p>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-3">
                                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                                </svg>
                                                <p class="font-semibold">0929 209 0712</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Quick Contact Options -->
                                    <div class="grid grid-cols-1 gap-4">
                                        <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-shadow duration-300">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-gray-900">24/7 Support</p>
                                                    <p class="text-sm text-gray-600">We're always here to help</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md transition-shadow duration-300">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-gray-900">Quick Response</p>
                                                    <p class="text-sm text-gray-600">Fast email replies</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Form -->
                        <div class="fade-in">
                            <div class="info-card bg-white rounded-3xl p-8 shadow-lg border border-gray-100">
                                <div class="mb-8">
                                    <h2 class="text-3xl font-bold text-gray-900 mb-2 flex items-center">
                                        <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                        </svg>
                                        Message Form
                                    </h2>
                                    <p class="text-gray-600">Send us a message and we'll get back to you soon</p>
                                </div>
                                
                                <form class="validate space-y-6" action="messageexec.php" method="POST">
                                    <div>
                                        <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">
                                            Name <span class="text-red-500">*</span>
                                        </label>
                                        <input 
                                            id="name" 
                                            class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none" 
                                            type="text" 
                                            name="name" 
                                            placeholder="Enter your full name"
                                            required
                                        />
                                    </div>
                                    
                                    <div>
                                        <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">
                                            Email <span class="text-red-500">*</span>
                                        </label>
                                        <input 
                                            id="email" 
                                            class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none" 
                                            type="email" 
                                            name="email" 
                                            placeholder="example@email.com"
                                            required
                                        />
                                    </div>
                                    
                                    <div>
                                        <label for="subject" class="block text-sm font-semibold text-gray-900 mb-2">
                                            Subject <span class="text-red-500">*</span>
                                        </label>
                                        <input 
                                            id="subject" 
                                            class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none" 
                                            type="text" 
                                            name="subject" 
                                            placeholder="What is this regarding?"
                                            required
                                        />
                                    </div>
                                    
                                    <div>
                                        <label for="message" class="block text-sm font-semibold text-gray-900 mb-2">
                                            Message <span class="text-red-500">*</span>
                                        </label>
                                        <textarea 
                                            id="message" 
                                            class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none resize-none" 
                                            name="message" 
                                            rows="5" 
                                            placeholder="Tell us how we can help you..."
                                            required
                                        ></textarea>
                                    </div>
                                    
                                    <div>
                                        <button 
                                            type="submit" 
                                            name="Submit" 
                                            class="submit-btn w-full bg-blue-600 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:ring-opacity-50 transition-all duration-300"
                                        >
                                            <span class="flex items-center justify-center">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                                </svg>
                                                Send Message
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Contact Methods -->
                    <div class="grid md:grid-cols-3 gap-8 mt-16">
                        <div class="info-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">Email Us</h4>
                                <p class="text-gray-600 text-sm">Send detailed inquiries via email</p>
                            </div>
                        </div>
                        
                        <div class="info-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">Call Us</h4>
                                <p class="text-gray-600 text-sm">Direct phone support available</p>
                            </div>
                        </div>
                        
                        <div class="info-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">Visit Us</h4>
                                <p class="text-gray-600 text-sm">Come to our office for assistance</p>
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

        // Form validation and enhancement
        const form = document.querySelector('.validate');
        const inputs = form.querySelectorAll('input, textarea');

        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });

            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });

        // Submit button enhancement
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('.submit-btn');
            submitBtn.innerHTML = '<span class="flex items-center justify-center"><svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Sending...</span>';
        });
    </script>
</body>
</html>