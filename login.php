<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "birthday_booking");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // User check
    $sql = "SELECT * FROM tbl_users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Agar plain text password store karyu hoy
        if ($password === $row['password']) {
            // Session set
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];

            // Success -> index.php
            header("Location: index.php");
            exit();
        } else {
            
            // Wrong password -> back to login.html
            echo "<script>alert('Invalid Password!'); window.location='login.html';</script>";
            exit();
        }
    } else {
        // Email not found -> back to login.html
        echo "<script>alert('Invalid Email!'); window.location='login.html';</script>";
        exit();
    }
}
?>