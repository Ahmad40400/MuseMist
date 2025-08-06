<?php
$host = 'localhost';
$db   = 'musemist_db';
$user = 'root';
$pass = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Auto logout after 20 seconds of inactivity
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 180)) {
        session_unset();
        session_destroy();
        header("Location: login.php?timeout=1");
        exit();
    }
    $_SESSION['last_activity'] = time();

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
