<?php
// config/db.php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');     // CHANGE THIS to your database username
define('DB_PASS', '');         // CHANGE THIS to your database password
define('DB_NAME', 'movie_booking_db');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}
?>
