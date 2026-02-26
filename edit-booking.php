<?php
$conn = mysqli_connect("localhost", "root", "", "birthday_booking");
$id = $_GET['id'];
if ($conn) {
    // die("Connection failed: " . mysqli_connect_error());
    $query = "SELECT * FROM `tbl_booking` WHERE `id` = '$id'";
    $result = mysqli_query($conn, $query);
    $birthday_booking = $result->fetch_assoc();
} else {
    print_r("connection failed");
}
?>
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from carrent.aanwebsolutions.com/demo/contact.php by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 13 Aug 2025 10:02:10 GMT -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="imgs/favicon.png">
    <title>Contact Us - AutoElite</title>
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
                      
                    </button>

                  </div>

                  <!-- Regular Menu Items -->
                  <a href="about.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">About Us</a>
                  <a href="categories.html" class="text-gray-700 hover:text-indigo-600 font-medium transition">Categories</a>
                  <a href="booking.html" class="text-gray-700 hover:text-indigo-600 font-medium transition"> Booking</a>   
                  <a href="contact.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">Contact</a>
                </nav>

                <!-- Auth Buttons -->
                <div class="hidden lg:flex items-center space-x-4">
                    <a href="login.html" class="text-gray-700 hover:text-indigo-600 font-medium transition">Sign In</a>
                    <a href="login.html" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-2.5 rounded-full font-medium hover:from-indigo-700 hover:to-purple-700 transition shadow-md">
                        Register
                    </a>
                </div>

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
                            <span class="font-medium">Home</span>
                           
                        </button>
                       
                    </div>

                    <!-- About Us -->
                    <div class="border-b border-gray-100">
                        <a href="about.php" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 font-medium transition">About Us</a>
                    </div>

                    <!-- Car Listing -->
                    <div class="border-b border-gray-100">
                        <a href="categories.html" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 font-medium transition">Car Listing</a>
                    </div>

                    <!-- Car Detail Section with Submenu -->
                    <div class="border-b border-gray-100">
                        <button onclick="toggleSubmenu('cardetail')" class="w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-gray-50 transition menu-item-button">
                            <span class="font-medium">Car Detail</span>
                            <svg class="w-5 h-5 text-gray-400 arrow-icon" id="cardetail-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                        
                    </div>

                   

                    <!-- Contact -->
                    <div class="border-b border-gray-100">
                        <a href="contact.php" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 font-medium transition">Contact</a>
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
    
    <!-- Contact Hero Section -->
    <section class="relative bg-gradient-to-r from-indigo-900 to-purple-900 py-32">
        <div class="absolute inset-0 bg-[url('../../images.pexels.com/photos/3802510/pexels-photo-38025109245.jpg?auto=compress&amp;cs=tinysrgb&amp;w=1260&amp;h=750&amp;dpr=2')] bg-cover bg-center opacity-20"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-900 to-purple-900 opacity-90"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Book Your Decoration</h1>
            <p class="text-xl text-indigo-100 max-w-2xl mx-auto">
                Have questions? We're here to help. Contact our team for assistance with bookings, inquiries, or support.
            </p>
        </div>
    </section>

    <!-- Contact Information Section -->
     <section class="py-16">
          
    <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-xl p-8">

      <form action="booking-submit.php" method="POST">

      <img src="data:image/jpeg;base64,<?php echo $birthday_booking['photo'] ?>" style="max-width:200px; height:auto; object-fit:contain;"/>
        <div class="mb-4">
          <label class="block font-medium mb-2">Time</label>
          <input type="time" name="time" class="w-full border rounded-lg px-4 py-2" required>
        </div>

        
        <div class="mb-4">
          <label class="block font-medium mb-2">Event Date</label>
          <input type="date" name="event_date" class="w-full border rounded-lg px-4 py-2" required>
        </div>
        
        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-semibold">
          Book Decoration
        </button>
      </form>
    </div>
  </section>


<div class="max-w-3xl mx-auto space-y-6">
                <!-- FAQ Item 1 -->
                <div class="faq-item bg-white rounded-xl shadow-md overflow-hidden ">
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-item bg-white rounded-xl shadow-md overflow-hidden">
                    
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-item bg-white rounded-xl shadow-md overflow-hidden">
                    
                </div>
                <!-- FAQ Item 4 -->
                <div class="faq-item bg-white rounded-xl shadow-md overflow-hidden">
                    
                    <div class="faq-answer hidden px-6 pb-4 text-gray-600 bg-gray-50">
                        Free cancellation up to 24 hours before your rental start time. Late cancellations may incur a fee.
                    </div>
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

<!-- Mirrored from carrent.aanwebsolutions.com/demo/contact.php by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 13 Aug 2025 10:02:11 GMT -->
</html>