<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$event_id = $_POST['event_id'];
$tickets = $_POST['tickets'];
$payment_method = $_POST['payment_method'];

$event_query = mysqli_query($conn, "SELECT * FROM events WHERE event_id=$event_id");
$event = mysqli_fetch_assoc($event_query);

if ($tickets <= 0) {
    echo "<script>alert('Invalid ticket quantity'); window.location.href='index.php';</script>";
    exit();
}

if ($tickets > $event['seats']) {
    echo "<script>alert('Not enough seats available'); window.location.href='index.php';</script>";
    exit();
}

$user_check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (mysqli_num_rows($user_check) > 0) {
    $user = mysqli_fetch_assoc($user_check);
    $user_id = $user['user_id'];
} else {
    mysqli_query($conn, "INSERT INTO users(full_name, email, phone)
                         VALUES('$name', '$email', '$phone')");
    $user_id = mysqli_insert_id($conn);
}

$total_amount = $tickets * $event['price'];

mysqli_query($conn, "INSERT INTO bookings(user_id, event_id, tickets, total_amount)
                     VALUES($user_id, $event_id, $tickets, $total_amount)");

$booking_id = mysqli_insert_id($conn);

mysqli_query($conn, "INSERT INTO payments(booking_id, payment_method, payment_status, amount)
                     VALUES($booking_id, '$payment_method', 'Paid', $total_amount)");

echo "<script>alert('Booking Successful'); window.location.href='index.php';</script>";
?>