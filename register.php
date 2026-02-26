<?php
$conn = mysqli_connect("localhost", "root", "", "birthday_booking");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $address    = $_POST['address'];
    $password = $_POST['password'];

    // Secure password
    // $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into same table with user_type = 'user'
    $query = "INSERT INTO tbl_users (name, email, phone,address,password) 
              VALUES ('$name', '$email', '$phone','$address','$password')";

    if (mysqli_query($conn, $query)) {
        echo "Registration successful!";
        header("Location: login.html");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

