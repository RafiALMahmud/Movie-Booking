<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireRole('admin');
require_once '../includes/header.php';

$error = '';
$success = '';

// Fetch Movies and Theatres for Dropdown
$movies = $pdo->query("SELECT id, title FROM movies ORDER BY title")->fetchAll();
$theatres = $pdo->query("SELECT id, name, city FROM theatres ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movie_id = $_POST['movie_id'];
    $theatre_id = $_POST['theatre_id'];
    $show_time = $_POST['show_time'];
    $price = $_POST['price'];

    if (empty($movie_id) || empty($theatre_id) || empty($show_time) || empty($price)) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO shows (movie_id, theatre_id, show_time, ticket_price, status) VALUES (?, ?, ?, ?, 'active')");
        if ($stmt->execute([$movie_id, $theatre_id, $show_time, $price])) {
            $success = "Show scheduled successfully.";
        } else {
            $error = "Failed to schedule show.";
        }
    }
}
?>

<div class="container mt-3">
    <h1>Schedule New Show</h1>
    
    <div class="admin-nav" style="margin-bottom: 20px; padding: 10px; background: #222; border-radius: 4px;">
        <a href="index.php" class="btn btn-secondary">Dashboard</a>
        <a href="shows.php" class="btn btn-secondary">All Shows</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="form-container" style="margin-top: 20px;">
        <form method="POST">
            <div class="form-group">
                <label>Select Movie</label>
                <select name="movie_id" class="form-control" required>
                    <option value="">-- Choose Movie --</option>
                    <?php foreach ($movies as $m): ?>
                        <option value="<?php echo $m['id']; ?>"><?php echo htmlspecialchars($m['title']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Select Theatre</label>
                <select name="theatre_id" class="form-control" required>
                    <option value="">-- Choose Theatre --</option>
                    <?php foreach ($theatres as $t): ?>
                        <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['name']) . " (" . $t['city'] . ")"; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Show Time</label>
                <input type="datetime-local" name="show_time" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Ticket Price ($)</label>
                <input type="number" name="price" class="form-control" min="0" step="0.01" value="12.00" required>
            </div>

            <button type="submit" class="btn" style="width: 100%;">Create Show</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
