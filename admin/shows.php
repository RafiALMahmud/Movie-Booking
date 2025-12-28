<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireRole('admin');
require_once '../includes/header.php';

// Handle Status Toggle
if (isset($_POST['toggle_id'])) {
    $current_status = $_POST['current_status'];
    $new_status = ($current_status === 'active') ? 'cancelled' : 'active';
    
    $stmt = $pdo->prepare("UPDATE shows SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $_POST['toggle_id']]);
}

// Fetch Shows with Movie and Theatre info
$sql = "
    SELECT s.*, m.title as movie_title, t.name as theatre_name 
    FROM shows s
    JOIN movies m ON s.movie_id = m.id
    JOIN theatres t ON s.theatre_id = t.theatre_id
    ORDER BY s.show_time DESC
";
// Note: In my schema I used 'id' for theatres, but in query I might need to check if I made a mistake.
// Schema: theatres.id. 
// Correct Query:
$sql = "
    SELECT s.*, m.title as movie_title, t.name as theatre_name 
    FROM shows s
    JOIN movies m ON s.movie_id = m.id
    JOIN theatres t ON s.theatre_id = t.id
    ORDER BY s.show_time DESC
";

$stmt = $pdo->query($sql);
$shows = $stmt->fetchAll();
?>

<div class="container mt-3">
    <h1>All Shows</h1>
     <div class="admin-nav" style="margin-bottom: 20px; padding: 10px; background: #222; border-radius: 4px;">
        <a href="index.php" class="btn btn-secondary">Dashboard</a>
        <a href="movies.php" class="btn btn-secondary">Manage Movies</a>
        <a href="shows.php" class="btn btn-secondary">Manager Pending Shows</a>
    </div>

    <table style="width: 100%; border-collapse: collapse; background: #333; color: white;">
        <thead>
            <tr style="background: #222;">
                <th style="padding: 10px;">Show ID</th>
                <th style="padding: 10px;">Movie</th>
                <th style="padding: 10px;">Theatre</th>
                <th style="padding: 10px;">Time</th>
                <th style="padding: 10px;">Status</th>
                <th style="padding: 10px; text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($shows as $show): ?>
            <tr style="border-bottom: 1px solid #444;">
                <td style="padding: 10px;">#<?php echo $show['id']; ?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($show['movie_title']); ?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($show['theatre_name']); ?></td>
                <td style="padding: 10px;"><?php echo $show['show_time']; ?></td>
                <td style="padding: 10px;">
                    <span style="padding: 4px 8px; border-radius: 4px; background: <?php echo $show['status'] === 'active' ? 'var(--success-color)' : 'var(--error-color)'; ?>; color: black;">
                        <?php echo ucfirst($show['status']); ?>
                    </span>
                </td>
                <td style="padding: 10px; text-align: right;">
                    <form method="POST">
                        <input type="hidden" name="toggle_id" value="<?php echo $show['id']; ?>">
                        <input type="hidden" name="current_status" value="<?php echo $show['status']; ?>">
                        <?php if ($show['status'] === 'active'): ?>
                            <button type="submit" class="btn" style="background: var(--error-color);">Cancel</button>
                        <?php else: ?>
                            <button type="submit" class="btn" style="background: var(--success-color); color: black;">Activate</button>
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
