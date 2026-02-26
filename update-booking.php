<?php
$conn = mysqli_connect("localhost", "root", "", "birthday_booking");

// URL ma id avse -> booking.php?id=5
if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    die(" ID not found in URL");
}

if ($conn) {
    $query = "SELECT * FROM tbl_booking WHERE id = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $birthday_booking = mysqli_fetch_assoc($result);
    } else {
        die(" No booking found for ID = $id");
    }
} else {
    die(" Connection failed: " . mysqli_connect_error());
}
?>
