<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli(
  "YOUR-RDS-ENDPOINT",
  "admin",
  "YOUR_PASSWORD",
  "booking-db(database name)"
);

if ($conn->connect_error) {
    die("Database connection failed");
}

$name   = $_POST['name'];
$email  = $_POST['email'];
$phone  = $_POST['phone'];
$date   = $_POST['date'];
$time   = $_POST['time'];
$guests = $_POST['guests'];

$sql = "INSERT INTO reservations 
(name, email, phone, booking_date, booking_time, guests)
VALUES ('$name','$email','$phone','$date','$time','$guests')";

if ($conn->query($sql)) {
    header("Location: success.html");
} else {
    echo "Error: " . $conn->error;
}
?>
