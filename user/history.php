<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireLogin();
require_once '../includes/header.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT b.*, m.title, t.name as theatre_name, s.show_time,
           (SELECT COUNT(*) FROM booking_seats bs WHERE bs.booking_id = b.id) as seat_count
    FROM bookings b
    JOIN shows s ON b.show_id = s.id
    JOIN movies m ON s.movie_id = m.id
    JOIN theatres t ON s.theatre_id = t.id
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();
?>

<div class="container mt-3">
    <h1>My Bookings</h1>
    
    <?php if(empty($bookings)): ?>
        <p>You haven't booked any tickets yet. <a href="../index.php">Browse Movies</a></p>
    <?php else: ?>
        <div style="display: grid; gap: 20px;">
            <?php foreach ($bookings as $b): ?>
            <div style="background: #333; padding: 20px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2><?php echo htmlspecialchars($b['title']); ?></h2>
                    <p class="text-muted"><?php echo htmlspecialchars($b['theatre_name']); ?> | <?php echo $b['show_time']; ?></p>
                    <p>Booking ID: #<?php echo $b['id']; ?> | Date: <?php echo $b['booking_date']; ?></p>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 1.5rem; color: var(--success-color);">$<?php echo $b['total_amount']; ?></div>
                    <p><?php echo $b['seat_count']; ?> Seats</p>
                    <span style="padding: 4px 8px; background: #555; border-radius: 4px; font-size: 0.8rem;"><?php echo ucfirst($b['status']); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
