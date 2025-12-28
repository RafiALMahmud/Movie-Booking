<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireRole('manager');
require_once '../includes/header.php';

$manager_id = $_SESSION['user_id'];
$message = '';

// Handle Add Show
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_show'])) {
    $movie_id = $_POST['movie_id'];
    $theatre_id = $_POST['theatre_id'];
    $show_time = $_POST['show_time'];
    
    // Validate theatre belongs to manager
    $check = $pdo->prepare("SELECT id FROM theatres WHERE id = ? AND manager_id = ?");
    $check->execute([$theatre_id, $manager_id]);
    
    if ($check->rowCount() > 0) {
        $stmt = $pdo->prepare("INSERT INTO shows (movie_id, theatre_id, show_time, status) VALUES (?, ?, ?, 'active')");
        if ($stmt->execute([$movie_id, $theatre_id, $show_time])) {
            $message = "Show scheduled successfully!";
        } else {
            $message = "Error scheduling show.";
        }
    } else {
        $message = "Invalid theatre selected.";
    }
}

// Fetch Manager's Theatres for Dropdown
$theatres = $pdo->prepare("SELECT id, name FROM theatres WHERE manager_id = ?");
$theatres->execute([$manager_id]);
$myTheatres = $theatres->fetchAll();

// Fetch All Movies for Dropdown
$movies = $pdo->query("SELECT id, title FROM movies");
$allMovies = $movies->fetchAll();

// Fetch Existing Shows
$stmt = $pdo->prepare("
    SELECT s.*, m.title, t.name as theatre_name 
    FROM shows s 
    JOIN movies m ON s.movie_id = m.id
    JOIN theatres t ON s.theatre_id = t.id
    WHERE t.manager_id = ?
    ORDER BY s.show_time DESC
");
$stmt->execute([$manager_id]);
$myShows = $stmt->fetchAll();
?>

<div class="container mt-3">
    <h1>Manage Shows</h1>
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
        <h3>Schedule New Show</h3>
        <form method="POST" style="display: grid; gap: 10px; grid-template-columns: 1fr 1fr 1fr auto;">
            <select name="movie_id" class="form-control" required>
                <option value="">Select Movie</option>
                <?php foreach ($allMovies as $m): ?>
                    <option value="<?php echo $m['id']; ?>"><?php echo htmlspecialchars($m['title']); ?></option>
                <?php endforeach; ?>
            </select>
            
            <select name="theatre_id" class="form-control" required>
                <option value="">Select Theatre</option>
                <?php foreach ($myTheatres as $t): ?>
                    <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['name']); ?></option>
                <?php endforeach; ?>
            </select>
            
            <input type="datetime-local" name="show_time" class="form-control" required>
            
            <button type="submit" name="add_show" class="btn">Schedule</button>
        </form>
    </div>

    <!-- List -->
    <table style="width: 100%; border-collapse: collapse; background: #333; color: white;">
        <thead>
            <tr style="background: #222;">
                <th style="padding: 10px;">Movie</th>
                <th style="padding: 10px;">Theatre</th>
                <th style="padding: 10px;">Time</th>
                <th style="padding: 10px;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($myShows as $show): ?>
            <tr style="border-bottom: 1px solid #444;">
                <td style="padding: 10px;"><?php echo htmlspecialchars($show['title']); ?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($show['theatre_name']); ?></td>
                <td style="padding: 10px;"><?php echo $show['show_time']; ?></td>
                <td style="padding: 10px;">
                    <?php echo ucfirst($show['status']); ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
