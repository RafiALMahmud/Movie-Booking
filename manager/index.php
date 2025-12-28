<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireRole('manager');
require_once '../includes/header.php';

$manager_id = $_SESSION['user_id'];

// Get Manager's Theatres
$stmt = $pdo->prepare("SELECT COUNT(*) FROM theatres WHERE manager_id = ?");
$stmt->execute([$manager_id]);
$myTheatres = $stmt->fetchColumn();

// Get Total Shows in Manager's Theatres
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM shows s 
    JOIN theatres t ON s.theatre_id = t.id 
    WHERE t.manager_id = ?
");
$stmt->execute([$manager_id]);
$myShows = $stmt->fetchColumn();

// Get Total Bookings for Manager's Shows
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM bookings b
    JOIN shows s ON b.show_id = s.id
    JOIN theatres t ON s.theatre_id = t.id
    WHERE t.manager_id = ?
");
$stmt->execute([$manager_id]);
$totalBookings = $stmt->fetchColumn();
?>

<div class="container mt-3">
    <h1>Manager Portal</h1>
    
    <div class="admin-nav" style="margin-bottom: 20px; padding: 10px; background: #222; border-radius: 4px;">
        <a href="index.php" class="btn btn-secondary">Dashboard</a>
        <a href="theatres.php" class="btn btn-secondary">My Theatres</a>
        <a href="shows.php" class="btn btn-secondary">My Shows</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div class="card" style="background: #333; padding: 20px; border-radius: 8px; text-align: center;">
            <h3>My Theatres</h3>
            <p style="font-size: 2rem; color: var(--primary-color);"><?php echo $myTheatres; ?></p>
            <a href="theatres.php" style="color: #bbb; text-decoration: underline;">Manage</a>
        </div>
        <div class="card" style="background: #333; padding: 20px; border-radius: 8px; text-align: center;">
            <h3>Active Shows</h3>
            <p style="font-size: 2rem; color: var(--success-color);"><?php echo $myShows; ?></p>
            <a href="shows.php" style="color: #bbb; text-decoration: underline;">Manage</a>
        </div>
        <div class="card" style="background: #333; padding: 20px; border-radius: 8px; text-align: center;">
            <h3>Total Bookings</h3>
            <p style="font-size: 2rem; color: #ffa500;"><?php echo $totalBookings; ?></p>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
