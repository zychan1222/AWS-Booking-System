<?php
// Database connection
$conn = new mysqli(
    "YOUR-RDS-ENDPOINT",
    "admin",
    "YOUR_DB_PASSWORD",
    "booking"
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Query bookings
$sql = "SELECT * FROM reservations";
$result = $conn->query($sql);

// CSV filename
$filename = "bookings_backup_" . date("Y-m-d_H-i-s") . ".csv";

// Force download headers
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Output stream
$output = fopen("php://output", "w");

// Header row
fputcsv($output, ["ID", "Name", "Email", "Phone", "Date", "Time", "Guests", "Notes"]);

// Data rows
while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
$conn->close();
exit;
?>