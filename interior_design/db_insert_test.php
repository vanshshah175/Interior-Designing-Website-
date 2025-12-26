<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "luxe_interiors";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ DB connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO contact_messages (name, email, subject, message)
        VALUES ('', '', '', '')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Inserted test row!";
} else {
    echo "❌ Insert error: " . $conn->error;
}
$conn->close();
?>
