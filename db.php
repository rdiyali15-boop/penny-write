<?php
$host = 'localhost';
$db   = 'u928702942_vip_players';
$user = 'u928702942_sudovip';
$pass = 'SuD0!@#Pl@yer$';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Log the error
    error_log('Database Connection Error: ' . $e->getMessage());
    
    // Show user-friendly message in development
    if (isset($_SERVER['HTTP_HOST']) && ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1')) {
        die('Database Connection Error: ' . $e->getMessage() . 
            '<br>DSN: ' . $dsn . 
            '<br>User: ' . $user . 
            '<br>Password: ' . (empty($password) ? '[not set]' : '[set]'));
    } else {
        // Production - show generic error
        http_response_code(500);
        die('Database connection failed. Please try again later or contact support.');
    }
}
