<?php
$host     = 'localhost';
$dbname   = 'nexora';
$username = 'root';
$password = '';

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throws exceptions on SQL errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetches data as associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Uses actual prepared statements
    ];
    $pdo = new PDO($dsn, $username, $password, $options);

} catch (PDOException $e) {
    // If connection fails, stop execution and log the error message
    // ⚠️ In production, don't echo $e->getMessage() to prevent leaking DB credentials
    die("Database connection failed: " . $e->getMessage());
}