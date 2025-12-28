<?php
require_once 'config/db.php';
$stmt = $pdo->query("SELECT id, title, genre FROM movies LIMIT 5");
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($movies);
?>
