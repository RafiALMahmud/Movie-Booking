<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireLogin();
require_once '../includes/header.php';

$booking_id = $_GET['id'];

// Fetch Booking Details
$stmt = $pdo->prepare("
    SELECT b.*, m.title, t.name as theatre_name, s.show_time
    FROM bookings b
    JOIN shows s ON b.show_id = s.id
    JOIN movies m ON s.movie_id = m.id
    JOIN theatres t ON s.theatre_id = t.id
    WHERE b.id = ? AND b.user_id = ?
");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch();

if (!$booking) {
    echo "Booking not found.";
    require_once '../includes/footer.php';
    exit();
}
?>

<div class="container mt-3" style="text-align: center; padding: 50px;">
    <div style="font-size: 4rem; color: var(--success-color);">✓</div>
    <h1>Booking Confirmed!</h1>
    <p>Thank you for your purchase.</p>
    
    <div style="background: #222; max-width: 500px; margin: 30px auto; padding: 20px; border-radius: 8px; text-align: left;">
        <p><strong>Booking ID:</strong> #<?php echo $booking['id']; ?></p>
        <p><strong>Movie:</strong> <?php echo htmlspecialchars($booking['title']); ?></p>
        <p><strong>Theatre:</strong> <?php echo htmlspecialchars($booking['theatre_name']); ?></p>
        <p><strong>Time:</strong> <?php echo $booking['show_time']; ?></p>
        <p><strong>Amount Paid:</strong> $<?php echo $booking['total_amount']; ?></p>
    </div>
    
    <a href="history.php" class="btn">View Booking History</a>
    <a href="../index.php" class="btn btn-secondary">Home</a>
</div>

<?php require_once '../includes/footer.php'; ?>
