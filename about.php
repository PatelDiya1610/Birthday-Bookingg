<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from carrent.aanwebsolutions.com/demo/about.php by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 13 Aug 2025 10:02:12 GMT -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="imgs/favicon.png">
    <title>About Us - MyCarRental</title>
    <script src="js/tailwind.js"></script>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="bg-gray-50">
    <!-- Top Bar -->
    <div class="bg-indigo-900 text-white py-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center text-sm">
                
            </div>
        </div>
    </div>

    <!-- Header with Dropdown -->
    <header class="bg-white shadow-lg relative z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <a href="index.php">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-2xl font-bold">M</span>
                        </div>
                        <div>
                            <span class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">MyBirthday</span>
                        </div>
                    </div>
                </a>
                
                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex space-x-8">
                  <!-- Home Dropdown -->
                  <div class="relative group">
                    <button class="text-gray-700 hover:text-indigo-600 font-medium transition flex items-center space-x-1">
                      <span><a href="index.php"> Home</a></span>
                      <!-- <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                      </svg> -->
                    </button>

                  
                  </div>

                  <!-- Regular Menu Items -->
                  <a href="about.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">About Us</a>
                  <a href="categories.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">Categories</a>
                  <a href="booking.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">Booking</a>
                  
                  <a href="contact.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">Contact</a>
                </nav>

                <!-- Auth Buttons -->
              <?php
                    if (isset($_SESSION['user_id'])) { ?>
                     <a href="logout.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">Logout</a>
                 <?php } else { ?>
                     <!-- Auth Buttons -->
                     <div class="hidden lg:flex items-center space-x-4">
                         <a href="login.html" class="text-gray-700 hover:text-indigo-600 font-medium transition">Sign In</a>
                         <a href="login.html"
                             class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-2.5 rounded-full font-medium hover:from-indigo-700 hover:to-purple-700 transition shadow-md">
                             Register

                         </a>
                     </div>
                 <?php }
                ?>

                <!-- Mobile Menu Button -->
                <button onclick="toggleMobileMenu()" class="lg:hidden text-gray-700 hover:text-indigo-600">
                    <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="lg:hidden hidden bg-white border-t shadow-lg">
                <div class="py-2">
                    <!-- Home Section with Submenu -->
                    <div class="border-b border-gray-100">
                        <button onclick="toggleSubmenu('home')" class="w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-gray-50 transition menu-item-button">
                           <span><a href="index.php"> Home</a></span>
                           
                        </button>
                      
                    </div>

                    <!-- About Us -->
                    <div class="border-b border-gray-100">
                        <a href="about.php" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 font-medium transition">About Us</a>
                    </div>

                    <!-- Car Listing -->
                    <div class="border-b border-gray-100">
                        <a href="categories.php" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 font-medium transition">Categories</a>
                    </div>

                  
                    <!-- Pages Section with Submenu -->
                    <div class="border-b border-gray-100">
                        <button onclick="toggleSubmenu('pages')" class="w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-gray-50 transition menu-item-button">
                            <span class="font-medium">Pages</span>
                            <svg class="w-5 h-5 text-gray-400 arrow-icon" id="pages-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                        <div id="pages-submenu" class="mobile-submenu bg-gray-50">
                            <a href="dashboard.html" class="block px-8 py-2 text-gray-600 hover:text-indigo-600 hover:bg-white transition">Dashboard</a>
                            <a href="profile-settings.html" class="block px-8 py-2 text-gray-600 hover:text-indigo-600 hover:bg-white transition">Profile Settings</a>
                            <!-- <a href="blog-list.html" class="block px-8 py-2 text-gray-600 hover:text-indigo-600 hover:bg-white transition">Blog List</a>
                            <a href="blog-detail.html" class="block px-8 py-2 text-gray-600 hover:text-indigo-600 hover:bg-white transition">Blog Detail</a>
                            <a href="blog-detail-sidebar.html" class="block px-8 py-2 text-gray-600 hover:text-indigo-600 hover:bg-white transition">Blog Detail With Sidebar</a>
                            <a href="404.html" class="block px-8 py-2 text-gray-600 hover:text-indigo-600 hover:bg-white transition">404 Page</a> -->
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="border-b border-gray-100">
                        <a href="contact.html" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 font-medium transition">Contact</a>
                    </div>
                </div>

                <!-- Sign In Button -->
                <div class="py-4 px-4 border-t bg-gray-50">
                    <a href="login.html" class="block w-full text-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-lg font-medium hover:from-indigo-700 hover:to-purple-700 transition shadow-md">
                        Sign In
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-indigo-900 to-purple-900 py-32">
        <div class="absolute inset-0 bg-[url('../../images.pexels.com/photos/3802510/pexels-photo-38025109245.jpg?auto=compress&amp;cs=tinysrgb&amp;w=1260&amp;h=750&amp;dpr=2')] bg-cover bg-center opacity-20"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-900 to-purple-900 opacity-90"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">About Us</h1>
            <p class="text-xl text-indigo-100 max-w-2xl mx-auto">
              "Making every birthday unforgettable with creative themes, elegant decorations, and joyful celebrations since [2020]."

            </p>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600 transform rotate-6 rounded-3xl"></div>
                    <img src="imgs/b7.webp" 
                         alt="Our Story" 
                         class="relative rounded-3xl shadow-xl">
                </div>
                <div>
                     <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Story</h2>
                    <p class="text-gray-600 mb-6">
                      Founded in 2015, began with a vision to make birthdays more memorable and stress-free for families. We started with small gatherings, but today we organize everything from intimate birthday parties to grand themed celebrations.


                    </p>
                    <p class="text-gray-600 mb-6">
                          Our experienced event planners specialize in unique themes, creative decorations, entertainment, catering, and venue management. Every detail is designed to create magical experiences for kids and adults alike.
                    </p>
                    <p class="text-gray-600 mb-6">
                        With over 500+ successful events and 8+ years of experience, we take pride in making your special day joyful, colorful, and unforgettable.

                    </p>
                    
                </div>
            </div>
        </div>
    </section>

    

    <!-- Team Section -->
   <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Meet Our Leadership Team</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    The experienced professionals behind MyBirthday success.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="relative mb-6 inline-block">
                        <div class="w-48 h-48 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full absolute top-2 left-2"></div>
                        <img src="imgs/profile5.webp" 
                             alt="CEO" 
                             class="w-48 h-48 object-cover rounded-full relative z-10">
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Disha Patel</h3>
                    <p class="text-indigo-600 mb-4">Creative Head</p>
                    <p class="text-gray-600">
                        Expert in theme & decoration
                    </p>
                </div>

                <div class="text-center">
                    <div class="relative mb-6 inline-block">
                        <div class="w-48 h-48 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full absolute top-2 left-2"></div>
                        <img src="imgs/photodiya.jpg"
                             alt="COO" 
                             class="w-48 h-48 object-cover rounded-full relative z-10">
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Diya Patel </h3>
                    <p class="text-indigo-600 mb-4">Operations Head </p>
                    <p class="text-gray-600">
                       Expert in planning & logistics
                    </p>
                </div>

                <div class="text-center">
                    <div class="relative mb-6 inline-block">
                        <div class="w-48 h-48 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full absolute top-2 left-2"></div>
                        <img src="imgs/profile2.jpg" 
                             alt="CTO" 
                             class="w-48 h-48 object-cover rounded-full relative z-10">
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Ekta Patel</h3>
                    <p class="text-indigo-600 mb-4"> Customer Relations</p>
                    <p class="text-gray-600">
                        Expert in client satisfaction
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- Call to Action -->
   
    <!-- Footer -->
     <footer class="bg-gray-900 text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <!-- Company Info -->
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-xl font-bold">M</span>
                        </div>
                        <span class="text-xl font-bold">MyBirthday</span>
                    </div>
                    <p class="text-gray-400 mb-6">
                        We make your birthdays unforgettable with creative themes, beautiful decorations, and hassle-free planning.                     </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition">Facebook</a>
                        <a href="#" class="text-gray-400 hover:text-white transition">Twitter</a>
                        <a href="#" class="text-gray-400 hover:text-white transition">Instagram</a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-6">Quick Links</h3>
                    <ul class="space-y-4">
                        <li><a href="index.php" class="text-gray-400 hover:text-white transition">Home</a></li>
                        <li><a href="categories.php" class="text-gray-400 hover:text-white transition">Decorations</a></li>
                        <li><a href="contact.html" class="text-gray-400 hover:text-white transition">Contact Us</a></li>
                        <li><a href="about.php" class="text-gray-400 hover:text-white transition">About Us</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h3 class="text-lg font-bold mb-6">Support</h3>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Help Center</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">FAQs</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Terms of Service</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-bold mb-6">Contact Us</h3>
                    <ul class="space-y-4 text-gray-400">
                        <li>123 Celebration Street</li>
                        <li>Surat, India</li>
                        <li>+91 98765 43210</li>
                        <li>support@mybirthdaybooking.com</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8">
                <p class="text-center text-gray-400">
                    © 2025 MyBirthday. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>

<!-- Mirrored from carrent.aanwebsolutions.com/demo/about.php by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 13 Aug 2025 10:02:13 GMT -->
</html>