<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /login.php");
        exit();
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        // Redirect to appropriate dashboard based on actual role
        if ($_SESSION['role'] === 'admin') {
            header("Location: /admin/index.php");
        } elseif ($_SESSION['role'] === 'manager') {
            header("Location: /manager/index.php");
        } else {
            header("Location: /index.php");
        }
        exit();
    }
}
?>
