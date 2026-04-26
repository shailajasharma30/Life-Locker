<?php
// php/db_connect.php
// Database configuration — update these values for deployment

define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Change for production
define('DB_PASS', '');            // Change for production
define('DB_NAME', 'lifelocker');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . mysqli_connect_error()
    ]));
}

mysqli_set_charset($conn, 'utf8mb4');
?>
