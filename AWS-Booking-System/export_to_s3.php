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

// Query data
$sql = "SELECT * FROM reservations";
$result = $conn->query($sql);

// CSV filename
$date = date("Y-m-d_H-i-s");
$filename = "/tmp/bookings_backup_$date.csv";

// Create CSV
$file = fopen($filename, "w");

// Header row
fputcsv($file, ["ID", "Name", "Email", "Phone", "Date", "Time", "Guests", "Notes"]);

while ($row = $result->fetch_assoc()) {
    fputcsv($file, $row);
}

fclose($file);
$conn->close();

// Upload to S3
$bucket = "YOUR-S3-BUCKET-NAME";
$s3Path = "backups/bookings_backup_$date.csv";

$command = "aws s3 cp $filename s3://$bucket/$s3Path";
exec($command, $output, $returnCode);

if ($returnCode === 0) {
    echo "<h2>Backup Successful</h2>";
    echo "<p>File uploaded to S3:</p>";
    echo "<p><strong>$s3Path</strong></p>";
} else {
    echo "<h2>Backup Failed</h2>";
    echo "<pre>";
    print_r($output);
    echo "</pre>";
}
?>