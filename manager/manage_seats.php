<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireRole('manager');
require_once '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: theatres.php");
    exit();
}

$theatre_id = $_GET['id'];
$manager_id = $_SESSION['user_id'];

// Verify ownership
$stmt = $pdo->prepare("SELECT * FROM theatres WHERE id = ? AND manager_id = ?");
$stmt->execute([$theatre_id, $manager_id]);
$theatre = $stmt->fetch();

if (!$theatre) {
    echo "<div class='container mt-3'>Access Denied</div>";
    exit();
}

$message = '';

// Handle Seat Generation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_seats'])) {
    $rows = $_POST['rows']; // e.g. 10
    $cols = $_POST['cols']; // e.g. 15
    $price = $_POST['price'];

    // Delete existing seats? For simplicity, yes, clear old layout.
    $pdo->prepare("DELETE FROM seats WHERE theatre_id = ?")->execute([$theatre_id]);

    $stmt = $pdo->prepare("INSERT INTO seats (theatre_id, seat_row, seat_number, price, seat_type) VALUES (?, ?, ?, ?, 'Standard')");
    
    $rowLabels = range('A', 'Z'); // A, B, C...
    
    for ($i = 0; $i < $rows; $i++) {
        $rowLabel = $rowLabels[$i] ?? 'Z'.$i; 
        for ($j = 1; $j <= $cols; $j++) {
            $stmt->execute([$theatre_id, $rowLabel, $j, $price]);
        }
    }
    $message = "Seats generated successfully! Total: " . ($rows * $cols);
}

// Get current seat count
$seatCount = $pdo->prepare("SELECT COUNT(*) FROM seats WHERE theatre_id = ?");
$seatCount->execute([$theatre_id]);
$totalSeats = $seatCount->fetchColumn();
?>

<div class="container mt-3">
    <h1>Manage Seats: <?php echo htmlspecialchars($theatre['name']); ?></h1>
    <a href="theatres.php" class="btn btn-secondary">Back</a>
    
    <?php if($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="mt-3" style="background: #2a2a2a; padding: 20px; border-radius: 8px; max-width: 500px;">
        <h3>Generate Seating Layout</h3>
        <p class="text-muted">Warning: This will clear existing seats for this theatre.</p>
        <p>Current Seats: <?php echo $totalSeats; ?></p>
        
        <form method="POST">
            <div class="form-group">
                <label>Number of Rows (A-Z)</label>
                <input type="number" name="rows" class="form-control" min="1" max="26" value="5" required>
            </div>
            <div class="form-group">
                <label>Seats per Row</label>
                <input type="number" name="cols" class="form-control" min="1" max="50" value="10" required>
            </div>
            <div class="form-group">
                <label>Default Price ($)</label>
                <input type="number" name="price" class="form-control" min="0" step="0.01" value="10.00" required>
            </div>
            <button type="submit" name="generate_seats" class="btn">Generate Layout</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
