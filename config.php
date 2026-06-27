<?php
// config.php
// Media Vision Label Database and Configuration File

define('DB_HOST', 'localhost');
define('DB_NAME', 'a1256576_mainweb');
define('DB_USER', 'a1256576_mainweb');
define('DB_PASS', 'duiwucwuwi');

// Admin Credentials
define('ADMIN_USER', 'ownermv9139@#');
define('ADMIN_PASS', 'Mqm199J@8nS#$');

// Start session securely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Connection Helper
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // Output clean message if connection fails
        die("Ошибка подключения к базе данных: " . $e->getMessage());
    }
}

// Clean Input Helper
function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>