<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireLogin();
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['seats']) || empty($_POST['seats'])) {
    echo "<div class='container mt-3'>No seats selected. <a href='../index.php'>Go Back</a></div>";
    require_once '../includes/footer.php';
    exit();
}

$show_id = $_POST['show_id'];
$selected_seats = $_POST['seats']; // Array of seat IDs
$user_id = $_SESSION['user_id'];

// Recalculate Total (Security: Don't trust frontend)
$placeholders = str_repeat('?,', count($selected_seats) - 1) . '?';
$stmt = $pdo->prepare("SELECT SUM(price) FROM seats WHERE id IN ($placeholders)");
$stmt->execute($selected_seats);
$total_amount = $stmt->fetchColumn();

// Verification (Check if already booked) in a real app would be needed here with transaction locking.
// For demo, we assume they are free.

if (isset($_POST['confirm_payment'])) {
    try {
        $pdo->beginTransaction();
        
        // 1. Create Booking
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, show_id, total_amount, status) VALUES (?, ?, ?, 'confirmed')");
        $stmt->execute([$user_id, $show_id, $total_amount]);
        $booking_id = $pdo->lastInsertId();
        
        // 2. Insert Booking Seats
        $seatStmt = $pdo->prepare("INSERT INTO booking_seats (booking_id, seat_id, price) VALUES (?, ?, (SELECT price FROM seats WHERE id = ?))");
        foreach ($selected_seats as $seat_id) {
            $seatStmt->execute([$booking_id, $seat_id, $seat_id]);
        }
        
        // 3. Create Payment Record
        $payStmt = $pdo->prepare("INSERT INTO payments (booking_id, amount, payment_method, status) VALUES (?, ?, 'Credit Card', 'success')");
        $payStmt->execute([$booking_id, $total_amount]);
        
        $pdo->commit();
        
        // Redirect to confirmation
        echo "<script>window.location.href='confirmation.php?id=$booking_id';</script>";
        exit();
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Payment failed: " . $e->getMessage();
    }
}
?>

<div class="container mt-3">
    <h1>Payment</h1>
    
    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
        <div style="flex: 1; background: #222; padding: 20px; border-radius: 8px;">
            <h3>Order Summary</h3>
            <p><strong>Show ID:</strong> <?php echo $show_id; ?></p>
            <p><strong>Seats:</strong> <?php echo count($selected_seats); ?></p>
            <hr style="border-color: #444;">
            <h2 style="color: var(--success-color);">Total: $<?php echo number_format($total_amount, 2); ?></h2>
        </div>
        
        <div class="form-container" style="flex: 1; margin: 0; max-width: none;">
            <h3>Enter Card Details (Dummy)</h3>
            <form method="POST">
                <input type="hidden" name="show_id" value="<?php echo $show_id; ?>">
                <?php foreach ($selected_seats as $s) echo "<input type='hidden' name='seats[]' value='$s'>"; ?>
                
                <div class="form-group">
                    <label>Card Number</label>
                    <input type="text" class="form-control" value="4111 2222 3333 4444" readonly>
                </div>
                <div style="display: flex; gap: 10px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Expiry</label>
                        <input type="text" class="form-control" value="12/25" readonly>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>CVV</label>
                        <input type="text" class="form-control" value="123" readonly>
                    </div>
                </div>
                
                <button type="submit" name="confirm_payment" class="btn" style="width: 100%; background: var(--success-color); color: black;">Pay $<?php echo number_format($total_amount, 2); ?></button>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
