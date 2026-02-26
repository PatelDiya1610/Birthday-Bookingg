<?php
$conn = mysqli_connect("localhost", "root", "", "birthday_booking");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// print_r("hello");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $message  = $_POST['message'];

    // Insert query
    $query = "INSERT INTO tbl_contact (name, email, message) 
              VALUES ('$name', '$email', '$message')";

    // Run query
    if (mysqli_query($conn, $query)) {
        echo '<script>window.location.href = "contact.php";</script>';
 "Successfully!" ;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>