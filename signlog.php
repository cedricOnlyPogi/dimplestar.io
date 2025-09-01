<?php
	
	
	$errors = array();
	
	if($_SERVER['REQUEST_METHOD'] == 'POST'){
	
	if(preg_match("/\S+/", $_POST['fname']) === 0){
		$errors['fname'] = "* First Name is required.";
	}
	if(preg_match("/\S+/", $_POST['lname']) === 0){
		$errors['lname'] = "* Last Name is required.";
	}
	if(preg_match("/.+@.+\..+/", $_POST['email']) === 0){
		$errors['email'] = "* Not a valid e-mail address.";
	}
	if(preg_match("/.{8,}/", $_POST['password']) === 0){
		$errors['password'] = "* Password Must Contain at least 8 Characters.";
	}
	if(strcmp($_POST['password'], $_POST['confirm_password'])){
		$errors['confirm_password'] = "* Password do not match.";
	}
	
	if(count($errors) === 0){
		$fname = mysqli_real_escape_string($con, $_POST['fname']);
		$lname = mysqli_real_escape_string($con, $_POST['lname']);
		$email = mysqli_real_escape_string($con, $_POST['email']);
		
		$password = hash('sha256', $_POST['password']);
		function createSalt(){
   			$string = md5(uniqid(rand(), true));
    		return substr($string, 0, 3);
		}
		$salt = createSalt();
		$password = hash('sha256', $salt . $password);
		
		$search_query = mysqli_query($con, "SELECT * FROM members WHERE email = '$email'");
		$num_row = mysqli_num_rows($search_query);
		if($num_row >= 1){
			$errors['email'] = "Email address is unavailable.";
		}else{
			$sql = "INSERT INTO members(`fname`, `lname`, `email`, `salt`, `password`) VALUES ('$fname', '$lname', '$email', '$salt', '$password')";
			$query = mysqli_query($con, $sql);
			$_POST['fname'] = '';
			$_POST['lname'] = '';
			$_POST['email'] = '';
			
			$successful = "You are successfully registered.";
		}
	}
	}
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
            <div class="max-w-4xl mx-auto">
                
                <!-- Page Title -->
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome</h1>
                    <p class="text-gray-600">Sign in to your account or create a new one</p>
                </div>

                <div class="grid lg:grid-cols-2 gap-8">
                    
                    <!-- Login Section -->
                    <div class="form-container bg-white rounded-2xl shadow-xl p-8">
                        <div class="text-center mb-6">
                            <h2 class="text-2xl font-bold text-gray-900">Sign In</h2>
                            <p class="text-gray-600 mt-2">Access your existing account</p>
                        </div>

                        <!-- Login Error Message -->
                        <?php if (isset($_GET['message'])): ?>
                        <div class="alert bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                                <?php echo htmlspecialchars($_GET['message']); ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <form action="login.php" method="POST" class="space-y-6">
                            <div>
                                <label for="login_email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="text" id="login_email" name="login_email" required 
                                       class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label for="login_password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                <input type="password" id="login_password" name="login_password" required 
                                       class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <button type="submit" name="submit" class="btn-primary w-full py-3 px-4 text-white font-semibold rounded-lg focus-ring">
                                Sign In
                            </button>
                        </form>
                    </div>

                    <!-- Sign Up Section -->
                    <div class="form-container bg-white rounded-2xl shadow-xl p-8">
                        <div class="text-center mb-6">
                            <h2 class="text-2xl font-bold text-gray-900">Sign Up</h2>
                            <p class="text-gray-600 mt-2">Create your new account</p>
                        </div>

                        <!-- Success Message -->
                        <?php if (isset($successful)): ?>
                        <div class="alert bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <?php echo htmlspecialchars($successful); ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <form method="post" action="signlog.php" class="space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="fname" class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                    <input type="text" id="fname" name="fname" placeholder="First Name"
                                           value="<?php if(isset($_POST['fname'])){echo htmlspecialchars($_POST['fname']);} ?>"
                                           class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php if(isset($errors['fname'])) echo 'border-red-300'; ?>">
                                    <?php if(isset($errors['fname'])): ?>
                                    <p class="text-red-600 text-sm mt-1"><?php echo $errors['fname']; ?></p>
                                    <?php endif; ?>
                                </div>
                                
                                <div>
                                    <label for="lname" class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                    <input type="text" id="lname" name="lname" placeholder="Last Name"
                                           value="<?php if(isset($_POST['lname'])){echo htmlspecialchars($_POST['lname']);} ?>"
                                           class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php if(isset($errors['lname'])) echo 'border-red-300'; ?>">
                                    <?php if(isset($errors['lname'])): ?>
                                    <p class="text-red-600 text-sm mt-1"><?php echo $errors['lname']; ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="text" id="email" name="email" placeholder="E-mail Address"
                                       value="<?php if(isset($_POST['email'])){echo htmlspecialchars($_POST['email']);} ?>"
                                       class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php if(isset($errors['email'])) echo 'border-red-300'; ?>">
                                <?php if(isset($errors['email'])): ?>
                                <p class="text-red-600 text-sm mt-1"><?php echo $errors['email']; ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <div>
                                <label for="pw" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                <input type="password" id="pw" name="password" placeholder="Password"
                                       class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php if(isset($errors['password'])) echo 'border-red-300'; ?>">
                                <?php if(isset($errors['password'])): ?>
                                <p class="text-red-600 text-sm mt-1"><?php echo $errors['password']; ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <div>
                                <label for="cpw" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                                <input type="password" id="cpw" name="confirm_password" placeholder="Confirm Password"
                                       class="form-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent <?php if(isset($errors['confirm_password'])) echo 'border-red-300'; ?>">
                                <?php if(isset($errors['confirm_password'])): ?>
                                <p class="text-red-600 text-sm mt-1"><?php echo $errors['confirm_password']; ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <button type="submit" name="submit" class="btn-primary w-full py-3 px-4 text-white font-semibold rounded-lg focus-ring">
                                Create Account
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="mt-12 text-center">
                    <div class="bg-blue-50 rounded-2xl p-6 inline-block">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Need Help?</h3>
                        <p class="text-gray-600 mb-4">Contact our support team for assistance</p>
                        <a href="contact.php" class="text-blue-600 hover:text-blue-700 font-medium">Contact Support</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <div class="mb-6">
                    <img src="xres/images/footer-logo.jpg" alt="Dimple Star Transport" class="h-16 mx-auto">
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

        // Enhanced form interactions
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });

        // Form validation feedback
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const button = this.querySelector('button[type="submit"]');
                button.innerHTML = 'Processing...';
                button.disabled = true;
            });
        });
    </script>
</body>
</html>