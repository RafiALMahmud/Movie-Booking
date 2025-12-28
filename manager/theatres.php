<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireRole('manager');
require_once '../includes/header.php';

$manager_id = $_SESSION['user_id'];
$message = '';

// Handle Add Theatre
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_theatre'])) {
    $name = $_POST['name'];
    $location = $_POST['location'];
    $city = $_POST['city'];
    
    // Check if limit reached? No limits.
    $stmt = $pdo->prepare("INSERT INTO theatres (manager_id, name, location, city) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$manager_id, $name, $location, $city])) {
        $message = "Theatre added successfully!";
    } else {
        $message = "Error adding theatre.";
    }
}

// Fetch Theatres
$stmt = $pdo->prepare("SELECT * FROM theatres WHERE manager_id = ? ORDER BY created_at DESC");
$stmt->execute([$manager_id]);
$theatres = $stmt->fetchAll();
?>

<div class="container mt-3">
    <h1>My Theatres</h1>
    <div class="admin-nav" style="margin-bottom: 20px; padding: 10px; background: #222; border-radius: 4px;">
        <a href="index.php" class="btn btn-secondary">Dashboard</a>
        <a href="theatres.php" class="btn btn-secondary">My Theatres</a>
        <a href="shows.php" class="btn btn-secondary">My Shows</a>
    </div>

    <?php if($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- Add Form -->
    <div style="background: #2a2a2a; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
        <h3>Add New Theatre</h3>
        <form method="POST" style="display: grid; gap: 10px; grid-template-columns: 1fr 1fr 1fr auto;">
            <input type="text" name="name" class="form-control" placeholder="Theatre Name" required>
            <input type="text" name="location" class="form-control" placeholder="Address/Location" required>
            <input type="text" name="city" class="form-control" placeholder="City" required>
            <button type="submit" name="add_theatre" class="btn">Add</button>
        </form>
    </div>

    <!-- List -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <?php foreach ($theatres as $theatre): ?>
        <div class="card" style="background: #333; padding: 20px; border-radius: 8px;">
            <h3><?php echo htmlspecialchars($theatre['name']); ?></h3>
            <p class="text-muted"><?php echo htmlspecialchars($theatre['location']) . ', ' . htmlspecialchars($theatre['city']); ?></p>
            <div style="margin-top: 15px;">
                <a href="manage_seats.php?id=<?php echo $theatre['id']; ?>" class="btn btn-secondary" style="font-size: 0.9rem;">Manage Seats</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
