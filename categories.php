<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "birthday_booking");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get filters
$type = isset($_GET['type']) ? $_GET['type'] : '';
$minPrice = isset($_GET['min_price']) ? $_GET['min_price'] : '';
$maxPrice = isset($_GET['max_price']) ? $_GET['max_price'] : '';
$sortName = isset($_GET['sort_name']) ? $_GET['sort_name'] : '';
$sortPrice = isset($_GET['sort_price']) ? $_GET['sort_price'] : '';

// Build query
$query = "SELECT * FROM tbl_decoration WHERE 1=1";

if (!empty($type)) {
    $query .= " AND categories LIKE '%" . mysqli_real_escape_string($conn, $type) . "%'";
}

// Add price range filter
if (!empty($minPrice) && is_numeric($minPrice)) {
    $query .= " AND amount >= " . mysqli_real_escape_string($conn, $minPrice);
}
if (!empty($maxPrice) && is_numeric($maxPrice)) {
    $query .= " AND amount <= " . mysqli_real_escape_string($conn, $maxPrice);
}

$orderBy = [];
if ($sortName) $orderBy[] = "decoration " . ($sortName == 'asc' ? 'ASC' : 'DESC');
if ($sortPrice) $orderBy[] = "amount " . ($sortPrice == 'asc' ? 'ASC' : 'DESC');

if (!empty($orderBy)) {
    $query .= " ORDER BY " . implode(", ", $orderBy);
} else {
    // Default sorting to ensure consistent results
    $query .= " ORDER BY id DESC";
}

$res = mysqli_query($conn, $query);

if (!$res) {
    die("Query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - MyBirthday</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="js/tailwind.js"></script>
</head>

<body class="bg-gray-50">

    <!-- Header -->
    <header class="bg-white shadow-lg relative z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="index.php" class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">M</span>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">MyBirthday</span>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex space-x-8">
                    <a href="index.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">Home</a>
                    <a href="about.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">About Us</a>
                    <a href="categories.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">Categories</a>
                    <a href="booking.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">Booking</a>
                    <a href="contact.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">Contact</a>
                </nav>

                <!-- Auth Buttons -->
                <div class="hidden lg:flex items-center space-x-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="logout.php" class="text-gray-700 hover:text-indigo-600 font-medium transition">Logout</a>
                    <?php else: ?>
                        <a href="login.html" class="text-gray-700 hover:text-indigo-600 font-medium transition">Sign In</a>
                        <a href="login.html" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-2.5 rounded-full font-medium hover:from-indigo-700 hover:to-purple-700 transition shadow-md">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section with Filters -->
    <!-- Hero Section with Filters (Improved) -->
    <section class="relative bg-gradient-to-r from-indigo-900 to-purple-900 py-32">
        <div class="absolute inset-0 bg-[url('../../images.pexels.com/photos/3802510/pexels-photo-38025109245.jpg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2')] bg-cover bg-center opacity-20"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-900 to-purple-900 opacity-90"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

            <!-- Hero Text -->
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Plan Your Perfect Birthday</h1>
            <p class="text-xl text-indigo-100 max-w-2xl mx-auto mb-12">
                Browse our extensive collection of premium decorations and find the perfect match for your needs.
            </p>

            <!-- Filters & Sorting -->
            <div class="flex flex-col md:flex-row justify-center items-center gap-6 flex-wrap">

                <!-- Category Buttons -->
                <div class="flex flex-wrap gap-3 justify-center">
                    <?php
                    $categories = ["Balloon Decoration", "Floral Decoration", "LED & Light Decoration", "Entry Gate Arch Decoration"];
                    echo '<button onclick="onClickCategory(\'\')" class="px-6 py-2 rounded-full font-medium transition ' . ($type == '' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-indigo-600 hover:text-white') . '">All Categories</button>';
                    foreach ($categories as $cat) {
                        $active = ($type == $cat) ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-indigo-600 hover:text-white';
                        echo "<button onclick=\"onClickCategory('" . $cat . "')\" class='px-6 py-2 rounded-full font-medium transition $active'>$cat</button>";
                    }
                    ?>
                </div>

                <!-- Sorting Form -->
                <form method="GET" action="categories.php" class="flex gap-3 flex-wrap justify-center items-center">
                    <input type="number" name="min_price" placeholder="Min Price" value="<?= htmlspecialchars($minPrice) ?>" class="border rounded-lg px-4 py-2 w-32 focus:ring-indigo-500 focus:border-indigo-500">
                    <input type="number" name="max_price" placeholder="Max Price" value="<?= htmlspecialchars($maxPrice) ?>" class="border rounded-lg px-4 py-2 w-32 focus:ring-indigo-500 focus:border-indigo-500">
                    <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">Apply</button>
                </form>
            </div>
        </div>
    </section>


    <!-- Decorations Grid -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while ($decoration = $res->fetch_assoc()): ?>
                <div class="bg-white rounded-2xl shadow-md overflow-hidden group hover:shadow-xl transition duration-300">
                    <div class="relative">
                        <img src="data:image/jpeg;base64,<?= $decoration['photo'] ?>" alt="<?= $decoration['decoration'] ?>" class="w-full h-80 object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h5 class="text-xl font-bold text-gray-900"><?= $decoration['decoration'] ?></h5>
                            <div class="text-lg font-semibold text-indigo-600 mb-4"><?= $decoration['amount'] ?></div>
                        </div>
                        <a href="booking.php?id=<?= $decoration['id'] ?>" class="block w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-center px-4 py-3 rounded-lg font-medium hover:from-indigo-700 hover:to-purple-700 transition">Book Now</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-xl font-bold">M</span>
                        </div>
                        <span class="text-xl font-bold">MyBirthday</span>
                    </div>
                    <p class="text-gray-400 mb-6">We make your birthdays unforgettable with creative themes, beautiful decorations, and hassle-free planning.</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-6">Quick Links</h3>
                    <ul class="space-y-4">
                        <li><a href="./index.php" class="text-gray-400 hover:text-white transition">Home</a></li>
                        <li><a href="./categories.php" class="text-gray-400 hover:text-white transition">Decorations</a></li>
                        <li><a href="./contact.php" class="text-gray-400 hover:text-white transition">Contact Us</a></li>
                        <li><a href="./about.php" class="text-gray-400 hover:text-white transition">About Us</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-6">Support</h3>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Help Center</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">FAQs</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Terms of Service</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Privacy Policy</a></li>
                    </ul>
                </div>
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
                <p class="text-center text-gray-400">© 2025 MyBirthday. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        function onClickCategory(type) {
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set('type', type);
            const minPrice = document.querySelector('input[name="min_price"]').value;
            const maxPrice = document.querySelector('input[name="max_price"]').value;
            if (minPrice) urlParams.set('min_price', minPrice);
            if (maxPrice) urlParams.set('max_price', maxPrice);
            
            window.location.href = "categories.php?" + urlParams.toString();
        }
    </script>
</body>

</html>