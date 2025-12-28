<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireRole('admin'); // Enforce Admin Access
require_once '../includes/header.php';

// Fetch quick stats
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$movieCount = $pdo->query("SELECT COUNT(*) FROM movies")->fetchColumn();
$theatreCount = $pdo->query("SELECT COUNT(*) FROM theatres")->fetchColumn();
$pendingShows = $pdo->query("SELECT COUNT(*) FROM shows")->fetchColumn(); // Just total shows for now
?>

<div class="container mt-3">
    <h1>Admin Dashboard</h1>
    <div class="admin-nav" style="margin-bottom: 20px; padding: 10px; background: #222; border-radius: 4px;">
        <a href="index.php" class="btn btn-secondary">Dashboard</a>
        <a href="manage_users.php" class="btn btn-secondary">Manage Users</a>
        <a href="movies.php" class="btn btn-secondary">Manage Movies</a>
        <a href="shows.php" class="btn btn-secondary">Manage Shows</a>
        <a href="add_show.php" class="btn btn-secondary">Add Show</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div class="card" style="background: #333; padding: 20px; border-radius: 8px; text-align: center;">
            <h3>Total Users</h3>
            <p style="font-size: 2rem; color: var(--primary-color);"><?php echo $userCount; ?></p>
        </div>
        <div class="card" style="background: #333; padding: 20px; border-radius: 8px; text-align: center;">
            <h3>Total Movies</h3>
            <p style="font-size: 2rem; color: var(--success-color);"><?php echo $movieCount; ?></p>
        </div>
        <div class="card" style="background: #333; padding: 20px; border-radius: 8px; text-align: center;">
            <h3>Total Theatres</h3>
            <p style="font-size: 2rem; color: #ffa500;"><?php echo $theatreCount; ?></p>
        </div>
        <div class="card" style="background: #333; padding: 20px; border-radius: 8px; text-align: center;">
            <h3>Total Shows</h3>
            <p style="font-size: 2rem; color: #00bfff;"><?php echo $pendingShows; ?></p>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
