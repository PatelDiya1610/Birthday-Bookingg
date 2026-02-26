<?php
session_start();
$userId=$_SESSION['user_id'];
$id = $_GET['id'];
$time = $_POST['time'];
$event_date = $_POST['event_date'];

$conn = mysqli_connect("localhost", "root", "", "birthday_booking");


if ($conn) {
    $query = "INSERT INTO tbl_booking(user_id,decoration_id,time,event_date) VALUES ('$userId','$id','$time','$event_date')";
    

    $res = mysqli_query($conn, $query);
    if ($res) {
        //if success
        echo '<script>window.location.href = "success.html";</script>';
    } else {
        //error
        echo '<script>window.location.href = "booking.php";</script>';
    }
} else {
    print_r("Database connection failed");
}