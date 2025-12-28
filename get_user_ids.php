<?php
require_once 'config/db.php';
$stmt = $pdo->query('SELECT id, email, role FROM users ORDER BY id');
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($users as $user) {
    echo "ID: {$user['id']}, Email: {$user['email']}, Role: {$user['role']}\n";
}
?>
