<?php
declare(strict_types=1);

$host = 'localhost';
$dbname = 'civic_management';
$dbuser = 'root';
$dbpass = '';

try {
    $dbh = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check includes/config.php and import database.sql.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
