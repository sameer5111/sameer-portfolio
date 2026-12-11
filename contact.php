<?php
// Database configuration (uses environment variables on Render, defaults to Laragon locally)
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$db   = getenv('DB_NAME') ?: 'portfolio_db';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: 'root';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name     = trim($_POST['full_name'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $mobile_number = trim($_POST['mobile_number'] ?? '');
    $subject       = trim($_POST['subject'] ?? '');
    $message       = trim($_POST['message'] ?? '');

    if ($full_name === '' || $email === '' || $subject === '' || $message === '') {
        die("Please fill in all required fields.");
    }

    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ];

        // Enable SSL when connecting to cloud MySQL (like TiDB Cloud)
        if ($host !== '127.0.0.1' && $host !== 'localhost') {
            $options[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
        }

        $pdo = new PDO($dsn, $user, $pass, $options);
        $stmt = $pdo->prepare(
            "INSERT INTO contact_messages (full_name, email, mobile_number, subject, message) 
             VALUES (:full_name, :email, :mobile_number, :subject, :message)"
        );

        $stmt->execute([
            ':full_name'     => $full_name,
            ':email'         => $email,
            ':mobile_number' => $mobile_number,
            ':subject'       => $subject,
            ':message'       => $message
        ]);

      echo "<script>alert('Message sent successfully!'); window.location.href='index.html';</script>";
    } catch (PDOException $e) {
        http_response_code(500);
        echo "Database error: " . htmlspecialchars($e->getMessage());
    }
}

?>