<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from carrent.aanwebsolutions.com/demo/index.php by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 13 Aug 2025 10:02:00 GMT -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="imgs/favicon.png">
    <title>MyBirthdayBooking - Premium Car Rental Service</title>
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
                        <div
                            class="w-12 h-12 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-2xl font-bold">M</span>
                        </div>
                        <div>
                            <span
                                class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">MyBirthday</span>
                            <!-- <span class="block text-xs text-gray-500">Premium Car Rentals</span> -->
                        </div>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex space-x-8">
                    <!-- Home Dropdown -->
                    <div class="relative group">
                        <button
                            class="text-gray-700 hover:text-indigo-600 font-medium transition flex items-center space-x-1">
                            <span><a href="index.php"> Home</a></span>
                            
                        </button>


                    </div>

                    <!-- Regular Menu Items -->
                    <a href="about.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">About Us</a>
                    <a href="categories.php"
                        class="text-gray-700 hover:text-indigo-600 font-medium transition">Categories</a>
                    <a href="booking.php"
                        class="text-gray-700 hover:text-indigo-600 font-medium transition">Booking</a>
                    <a href="contact.php"
                        class="text-gray-700 hover:text-indigo-600 font-medium transition">Contact</a>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="lg:hidden hidden bg-white border-t shadow-lg">
                <div class="py-2">
                    <!-- Home Section with Submenu -->
                    <div class="border-b border-gray-100">
                        <button onclick="toggleSubmenu('home')"
                            class="w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-gray-50 transition menu-item-button">
                            <span><a href="index.php"> Home</a></span>
                           
                        </button>

                    </div>

                    <!-- About Us -->
                    <div class="border-b border-gray-100">
                        <a href="about.php"
                            class="block px-4 py-3 text-gray-700 hover:bg-gray-50 font-medium transition">About Us</a>
                    </div>

                    <!-- Car Listing -->
                    <div class="border-b border-gray-100">
                        <a href="categories.php"
                            class="block px-4 py-3 text-gray-700 hover:bg-gray-50 font-medium transition">Car
                            Listing</a>
                    </div>

                    <!-- Car Detail Section with Submenu -->
                    <div class="border-b border-gray-100">
                        <button onclick="toggleSubmenu('cardetail')"
                            class="w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-gray-50 transition menu-item-button">
                            <span class="font-medium">Car Detail</span>
                            <svg class="w-5 h-5 text-gray-400 arrow-icon" id="cardetail-arrow" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </button>

                    </div>

                    <!-- Pages Section with Submenu -->
                    <div class="border-b border-gray-100">
                        <button onclick="toggleSubmenu('pages')"
                            class="w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-gray-50 transition menu-item-button">
                            <span class="font-medium">Pages</span>
                            <svg class="w-5 h-5 text-gray-400 arrow-icon" id="pages-arrow" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </button>
                        <div id="pages-submenu" class="mobile-submenu bg-gray-50">

                            <a href="dashboard.html"
                                class="block px-8 py-2 text-gray-600 hover:text-indigo-600 hover:bg-white transition">Dashboard</a>
                            <a href="profile-settings.html"
                                class="block px-8 py-2 text-gray-600 hover:text-indigo-600 hover:bg-white transition">Profile
                                Settings</a>
                            <a href="blog-list.html"
                                class="block px-8 py-2 text-gray-600 hover:text-indigo-600 hover:bg-white transition">Blog
                                List</a>
                            <a href="blog-detail.html"
                                class="block px-8 py-2 text-gray-600 hover:text-indigo-600 hover:bg-white transition">Blog
                                Detail</a>
                            <a href="blog-detail-sidebar.html"
                                class="block px-8 py-2 text-gray-600 hover:text-indigo-600 hover:bg-white transition">Blog
                                Detail With Sidebar</a>
                            <a href="404.html"
                                class="block px-8 py-2 text-gray-600 hover:text-indigo-600 hover:bg-white transition">404
                                Page</a>
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="border-b border-gray-100">
                        <a href="contact.php"
                            class="block px-4 py-3 text-gray-700 hover:bg-gray-50 font-medium transition">Contact</a>
                    </div>
                </div>

                <!-- Sign In Button -->
                <div class="py-4 px-4 border-t bg-gray-50">
                    <a href="login.html"
                        class="block w-full text-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-lg font-medium hover:from-indigo-700 hover:to-purple-700 transition shadow-md">
                        Sign In
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-indigo-900 to-purple-900 pt-8 pb-10 overflow-hidden">
        <div
            class="absolute inset-0 bg-[url('../../images.pexels.com/photos/3802510/pexels-photo-3802510.jpg')] bg-cover bg-center opacity-20">
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-900 to-purple-900 opacity-90"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
                    Celebrate Your Birthday in Style
                </h1>
                <p class="text-xl text-indigo-100 max-w-2xl mx-auto">
                    Choose from our premium selection of venues, themes, and services to make your birthday
                    unforgettable with fun, joy, and memories that last forever.
                </p>
            </div>
        </div>
    </section>

    <!-- Featured Cars Section -->
    <section id="fleet" class="bg-gray-50 pt-20 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Top Birthday Decoration</h2>
                <!-- <p class="text-gray-600 max-w-2xl mx-auto">
            Choose from our extensive collection of premium vehicles, each maintained to the highest standards of quality and comfort.
          </p> -->
            </div>

            <!-- Car Categories -->
            <div class="flex flex-wrap justify-center gap-4 mb-12">
                <button onclick="filterCars('all')" data-category="all"
                    class="filter-btn bg-indigo-600 text-white px-6 py-2 rounded-full font-medium transition">
                    All Decoration
                </button>
            </div>

            <!-- Cars Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">


                <?php
                $conn = mysqli_connect("localhost", "root", "", "birthday_booking");
                if ($conn) {
                    // print_r("connection is success");
                    $query = "SELECT * FROM tbl_decoration LIMIT 4";
                    $res = mysqli_query($conn, $query);
                } else {
                    print_r("connection failed");
                }
                ?>


                <?php

                while ($decoration =  $res->fetch_assoc()) {
                ?>
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden group hover:shadow-xl transition duration-300 car-card" data-category="luxury">
                        <div class="relative">
                            <img src="data:image/jpeg;base64,<?php echo $decoration['photo'] ?>"
                                alt="Mercedes S-Class"
                                class="w-full h-80 object-cover group-hover:scale-105 transition duration-500">

                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h5 class="text-xl font-bold text-gray-900"> <?php echo $decoration['decoration'] ?></h5>
                                <div class="text-lg font-semibold text-indigo-600 mb-4">
                                    <?php echo $decoration['amount'] ?> <span class="text-sm text-gray-500"></span>
                                </div>
                                <!-- <div class="text-2xl font-bold text-indigo-600">$299<span class="text-sm text-gray-500">/day</span></div> -->
                            </div>

                            <a href="booking.php?id=<?php echo $decoration['id']; ?>"
                                class="block w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-center px-4 py-3 rounded-lg font-medium hover:from-indigo-700 hover:to-purple-700 transition">
                                Book Now
                            </a>


                        </div>
                    </div>
                <?php  } ?>



            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <!-- <section class="py-20 bg-gray-50"> -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">How It Works</h2>
            
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Step 1 -->
            <div class="text-center">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl font-bold text-indigo-600">1</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Choose Your Package</h3>
                <p class="text-gray-600">
                    Browse our birthday themes & decoration packages and select the one that fits your celebration. </p>
            </div>

            <!-- Step 2 -->
            <div class="text-center">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl font-bold text-indigo-600">2</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Pick Date</h3>
                <p class="text-gray-600">
                    Select your preferred event date, time, and location for the birthday celebration. </p>
            </div>

            <!-- Step 3 -->
            <div class="text-center">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl font-bold text-indigo-600">3</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Book & Pay</h3>
                <p class="text-gray-600">
                    Add extras like balloons, entry gate, lights, or special décor, then confirm your booking securely.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="text-center">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-2xl font-bold text-indigo-600">4</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Celebrate & Enjoy</h3>
                <p class="text-gray-600">
                    Sit back, relax, and enjoy a hassle-free birthday party with everything perfectly arranged for you.
                </p>
            </div>
        </div>
    </div>
    </section>



    <!-- Testimonials Section -->
    <section class="py-20 bg-gradient-to-r from-indigo-900 to-purple-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-white mb-4">What Our Customers Say</h2>
                <p class="text-indigo-200 max-w-2xl mx-auto">
                    Don't just take our word for it. Here's what our satisfied customers have to say.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="flex items-center mb-6">
                        <img src="imgs/profile1.jpg" alt="Customer" class="w-12 h-12 rounded-full object-cover mr-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Michael Brown</h3>
                            <div class="flex text-yellow-400">
                                ★★★★★
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">
                        "Outstanding decoration! The theme setup was beautiful and the team was very professional. My
                        child’s birthday party turned out amazing. Will definitely book again." </p>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="flex items-center mb-6">
                        <img src="imgs/profile2.jpg" alt="Customer" class="w-12 h-12 rounded-full object-cover mr-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Sarah Wilson</h3>
                            <div class="flex text-yellow-400">
                                ★★★★★
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">
                        "The booking process was seamless, and the decoration exceeded my expectations. Excellent value
                        for a stress-free celebration." </p>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="flex items-center mb-6">
                        <img src="imgs/profile3.jpg" alt="Customer" class="w-12 h-12 rounded-full object-cover mr-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">David Thompson</h3>
                            <div class="flex text-yellow-400">
                                ★★★★★
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">
                        "The attention to detail and creativity was unmatched. MyBirthdayBooking made our special day
                        unforgettable." </p>
                </div>
            </div>
        </div>
    </section>





    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <!-- Company Info -->
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div
                            class="w-10 h-10 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-xl font-bold">M</span>
                        </div>
                        <span class="text-xl font-bold">MyBirthday</span>
                    </div>
                    <p class="text-gray-400 mb-6">
                        We make your birthdays unforgettable with creative themes, beautiful decorations, and
                        hassle-free planning. </p>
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
                        <li><a href="contact.php" class="text-gray-400 hover:text-white transition">Contact Us</a></li>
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

<!-- Mirrored from carrent.aanwebsolutions.com/demo/index.php by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 13 Aug 2025 10:02:10 GMT -->

</html>