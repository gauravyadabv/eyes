<?php
// config.php
$dbHost = 'localhost';
$dbName = 'hospital_db'; // Ensure you create this database in phpMyAdmin and import database.sql
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed. Please ensure MySQL is running, the database 'hospital_db' exists, and you have imported database.sql. Error: " . $e->getMessage());
}

// Helper function to get settings
function getSetting($pdo, $key, $default = '') {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = :key");
    $stmt->execute(['key' => $key]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['setting_value'] : $default;
}
?>
