<?php
$servername = "localhost";
$username   = "root";   // XAMPP default
$password   = "";       // XAMPP default
$dbname     = "luxe_interiors"; // must exist in phpMyAdmin

$conn = new mysqli($servername, $username, $password, $dbname);

// Force errors to be visible
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
} else {
    echo "✅ Connected successfully to database: " . $dbname;
}

$conn->close();
?>
