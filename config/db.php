<?php
$host     = 'localhost';     // Localhost IP
$dbname   = 'nexora';   // ⚠️ Change this to your actual database name
$username = 'root';          // Default XAMPP username
$password = '';              // Default XAMPP password is empty

try {
    // 1. Create the Data Source Name (DSN)
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    // 2. Options for error handling and data fetching formatting
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throws exceptions on SQL errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetches data as associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Uses actual prepared statements
    ];

    // 3. Establish the connection
    $pdo = new PDO($dsn, $username, $password, $options);

} catch (PDOException $e) {
    // If connection fails, stop execution and log the error message
    // ⚠️ In production, don't echo $e->getMessage() to prevent leaking DB credentials
    die("Database connection failed: " . $e->getMessage());
}