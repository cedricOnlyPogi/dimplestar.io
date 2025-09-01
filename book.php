<!DOCTYPE html>
<?php
	
	include 'php_includes/book.php';
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Now - Dimple Star Transport</title>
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
        .form-input, .form-select {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
        }
        
        .form-input:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        /* Radio button styling */
        .radio-option {
            transition: all 0.3s ease;
        }
        
        .radio-option:checked {
            background-color: #3b82f6;
            border-color: #3b82f6;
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
        
        /* Calendar styling */
        .calendar {
            font-family: 'Inter', sans-serif;
            font-size: 0.9em;
            background-color: #fff;
            color: #333;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.2em;
            width: 100%;
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        }
        
        .calendar .months {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            border-radius: 8px;
            color: #FFF;
            padding: 0.5em;
            text-align: center;
            margin-bottom: 0.5em;
        }
        
        .calendar .prev-month,
        .calendar .next-month {
            padding: 0;
        }
        
        .calendar .prev-month {
            float: left;
        }
        
        .calendar .next-month {
            float: right;
        }
        
        .calendar .current-month {
            margin: 0 auto;
            font-weight: 600;
        }
        
        .calendar .months .prev-month,
        .calendar .months .next-month {
            color: #FFF;
            text-decoration: none;
            padding: 0.3em 0.6em;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .calendar .months .prev-month:hover,
        .calendar .months .next-month:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .calendar table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 0.5em;
        }
        
        .calendar th {
            text-align: center;
            padding: 0.5em;
            font-weight: 600;
            color: #4b5563;
        }
        
        .calendar td {
            text-align: center;
            padding: 2px;
            width: 14.3%;
        }
        
        .calendar td span {
            display: block;
            color: #374151;
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            text-decoration: none;
            padding: 0.5em;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .calendar td span:hover {
            color: #3b82f6;
            background-color: #eff6ff;
            border-color: #3b82f6;
            transform: scale(1.05);
        }
        
        .calendar td.today span {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            border-color: #f59e0b;
            color: #fff;
            font-weight: 600;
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
                    <a href="book.php" class="nav-link bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg hover:bg-blue-700 focus-ring">Book Now</a>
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
                <a href="book.php" class="block bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg hover:bg-blue-700 focus-ring">Book Now</a>
            </div>
        </div>
    </header>

    <!-- User Authentication Section -->
    <div class="bg-blue-600 text-white">
        <div class="container mx-auto px-4 py-2">
            <div class="flex justify-end items-center text-sm">
                <span class="text-blue-200">
                    <?php include_once("php_includes/date_time.php"); ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1">
        <!-- Page Header -->
        <section class="hero-gradient py-16">
            <div class="container mx-auto px-4">
                <div class="text-center text-white">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 fade-in">Book Your Journey</h1>
                    <p class="text-xl opacity-90 max-w-2xl mx-auto fade-in">
                        Reserve your seat and enjoy comfortable travel with Dimple Star Transport
                    </p>
                </div>
            </div>
        </section>

        <!-- Booking Form Section -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto">
                    
                    <!-- Booking Form -->
                    <div class="fade-in">
                        <div class="info-card bg-white rounded-3xl p-8 shadow-lg border border-gray-100">
                            <div class="mb-8">
                                <h2 class="text-3xl font-bold text-gray-900 mb-2 flex items-center">
                                    <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Book Now!
                                </h2>
                                <p class="text-gray-600">Fill in the details below to reserve your seat</p>
                            </div>
                            
                            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="space-y-8">
                                
                                <!-- Trip Type Selection -->
                                <div class="bg-gray-50 rounded-2xl p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Trip Type</h3>
                                    <div class="flex space-x-6">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="way" value="1" class="radio-option w-5 h-5 text-blue-600 border-2 border-gray-300 focus:ring-blue-500" 
                                                   onclick="document.getElementById('datepick2').disabled=true" checked>
                                            <span class="ml-3 text-gray-700 font-medium">One Way</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="way" value="2" class="radio-option w-5 h-5 text-blue-600 border-2 border-gray-300 focus:ring-blue-500" 
                                                   onclick="document.getElementById('datepick2').disabled=false">
                                            <span class="ml-3 text-gray-700 font-medium">Two Way</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Origin and Destination -->
                                <div class="grid md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-900 mb-3">
                                            Origin <span class="text-red-500">*</span>
                                        </label>
                                        <select name="Origin" class="form-select w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none" required>
                                            <option value="0">Select Origin</option>
                                            <option value="San Lazaro">San Lazaro</option>
                                            <option value="Espana">Espana</option>
                                            <option value="Alabang">Alabang</option>
                                            <option value="Cabuyao">Cabuyao</option>
                                            <option value="Naujan">Naujan</option>
                                            <option value="Victoria">Victoria</option>
                                            <option value="Pinamalayan">Pinamalayan</option>
                                            <option value="Gloria">Gloria</option>
                                            <option value="Bongabong">Bongabong</option>
                                            <option value="Roxas">Roxas</option>
                                            <option value="Mansalay">Mansalay</option>
                                            <option value="Bulalacao">Bulalacao</option>
                                            <option value="Magsaysay">Magsaysay</option>
                                            <option value="San Jose">San Jose</option>
                                            <option value="Pola">Pola</option>
                                            <option value="Soccoro">Soccoro</option>
                                        </select>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-900 mb-3">
                                            Destination <span class="text-red-500">*</span>
                                        </label>
                                        <select name="Destination" class="form-select w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none" required>
                                            <option value="0">Select Destination</option>
                                            <option value="San Lazaro">San Lazaro</option>
                                            <option value="Espana">Espana</option>
                                            <option value="Alabang">Alabang</option>
                                            <option value="Cabuyao">Cabuyao</option>
                                            <option value="Naujan">Naujan</option>
                                            <option value="Victoria">Victoria</option>
                                            <option value="Pinamalayan">Pinamalayan</option>
                                            <option value="Gloria">Gloria</option>
                                            <option value="Bongabong">Bongabong</option>
                                            <option value="Roxas">Roxas</option>
                                            <option value="Mansalay">Mansalay</option>
                                            <option value="Bulalacao">Bulalacao</option>
                                            <option value="Magsaysay">Magsaysay</option>
                                            <option value="San Jose">San Jose</option>
                                            <option value="Pola">Pola</option>
                                            <option value="Soccoro">Soccoro</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Passengers and Bus Type -->
                                <div class="grid md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-900 mb-3">
                                            Number of Passengers <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="no_of_pass" min="1" max="10" 
                                               class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none" 
                                               placeholder="Enter number of passengers" required>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-900 mb-3">
                                            Bus Type <span class="text-red-500">*</span>
                                        </label>
                                        <select name="bustype" class="form-select w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none" required>
                                            <option value="0">Select Bus Type</option>
                                            <option value="Air Conditioned">Air Conditioned</option>
                                            <option value="Ordinary">Ordinary</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Date Selection -->
                                <div class="grid md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-900 mb-3">
                                            Departure Date <span class="text-red-500">*</span>
                                        </label>
                                        <input id="datepick1" name="Departure" 
                                               class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none" 
                                               placeholder="Select departure date" readonly required>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-900 mb-3">
                                            Return Date
                                        </label>
                                        <input id="datepick2" name="Return" 
                                               class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 focus:bg-white focus:outline-none" 
                                               placeholder="Select return date (optional)" readonly disabled>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="pt-4">
                                    <button type="submit" name="submit" id="submit" 
                                            class="submit-btn w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:ring-opacity-50 transition-all duration-300">
                                        <span class="flex items-center justify-center">
                                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Book My Trip
                                        </span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Booking Information Cards -->
                    <div class="grid md:grid-cols-3 gap-8 mt-16">
                        <div class="info-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">Easy Booking</h4>
                                <p class="text-gray-600 text-sm">Simple and quick reservation process</p>
                            </div>
                        </div>
                        
                        <div class="info-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">Best Prices</h4>
                                <p class="text-gray-600 text-sm">Competitive rates for quality service</p>
                            </div>
                        </div>
                        
                        <div class="info-card bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                            <div class="text-center">
                                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-2">On-Time Service</h4>
                                <p class="text-gray-600 text-sm">Reliable departure and arrival times</p>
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

    <!-- Date Picker Script -->
    <script type="text/javascript" src="js/datepickr.js"></script>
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
        const form = document.querySelector('form');
        const submitBtn = document.querySelector('.submit-btn');

        // Initialize date pickers
        new datepickr('datepick1', {
            'dateFormat': '20y-m-d'
        });
        
        new datepickr('datepick2', {
            'dateFormat': '20y-m-d'
        });

        // Form submission enhancement
        form.addEventListener('submit', function(e) {
            submitBtn.innerHTML = '<span class="flex items-center justify-center"><svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Processing Booking...</span>';
        });

        // Enhanced form validation
        const inputs = form.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.classList.add('ring-2', 'ring-blue-500', 'ring-opacity-50');
            });

            input.addEventListener('blur', function() {
                this.classList.remove('ring-2', 'ring-blue-500', 'ring-opacity-50');
            });
        });
    </script>
</body>
</html>