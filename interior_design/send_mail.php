<?php
echo "<h1>DEBUG: send_mail.php is running</h1>";
?>

<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "luxe_interiors");

// Check connection
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        $status = "success";
        $msg = "Thank you $name! Your message has been sent successfully 🎉";
    } else {
        $status = "error";
        $msg = "Oops! Something went wrong ❌<br>" . $conn->error;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Message Status</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #d4af37, #f5f5f5);
            margin: 0;
        }
        .card {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
            text-align: center;
            width: 400px;
            animation: fadeIn 1s ease;
        }
        .card h1 {
            font-size: 22px;
            margin-bottom: 20px;
        }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #d4af37;
            color: #fff;
            border-radius: 30px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn:hover { background: #b8941f; }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <div class="card">
        <?php if($status == "success"): ?>
            <h1 class="success">✅ <?php echo $msg; ?></h1>
        <?php else: ?>
            <h1 class="error">⚠️ <?php echo $msg; ?></h1>
        <?php endif; ?>
        <a href="InteriorDesign.html" class="btn">⬅ Back to Website</a>
        <a href="messages.php" class="btn">📩 View Messages</a>
    </div>
</body>
</html>
