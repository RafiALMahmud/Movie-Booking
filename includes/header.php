<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook - Online Movie Tickets</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<header>
    <div class="container">
        <nav>
            <a href="/index.php" class="logo">CineBook</a>
            <ul class="nav-links">
                <li><a href="/index.php">Movies</a></li>
                <li><a href="/available_shows.php">Showtimes</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li><a href="/admin/index.php">Admin Panel</a></li>
                    <?php elseif ($_SESSION['role'] === 'manager'): ?>
                        <li><a href="/manager/index.php">Manager Portal</a></li>
                    <?php else: ?>
                        <li><a href="/user/history.php">My Bookings</a></li>
                    <?php endif; ?>
                    <li><a href="/auth/logout.php" class="btn btn-secondary">Logout</a></li>
                <?php else: ?>
                    <li><a href="/login.php">Login</a></li>
                    <li><a href="/register.php" class="btn">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<main class="container">
