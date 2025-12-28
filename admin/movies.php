<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireRole('admin');
require_once '../includes/header.php';

// Handle Delete
if (isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM movies WHERE id = ?");
    $stmt->execute([$_POST['delete_id']]);
    echo "<script>window.location.href='movies.php';</script>";
}

// Fetch Movies
$stmt = $pdo->query("SELECT * FROM movies ORDER BY created_at DESC");
$movies = $stmt->fetchAll();
?>

<div class="container mt-3">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Manage Movies</h1>
        <a href="add_movie.php" class="btn">Add New Movie</a>
    </div>

    <!-- Admin Nav Clone for ease -->
    <div class="admin-nav" style="margin-bottom: 20px; padding: 10px; background: #222; border-radius: 4px;">
        <a href="index.php" class="btn btn-secondary">Dashboard</a>
        <a href="movies.php" class="btn btn-secondary">Manage Movies</a>
        <a href="shows.php" class="btn btn-secondary">Manager Pending Shows</a>
    </div>

    <table style="width: 100%; border-collapse: collapse; background: #333; color: white;">
        <thead>
            <tr style="background: #222;">
                <th style="padding: 10px; text-align: left;">Title</th>
                <th style="padding: 10px; text-align: left;">Genre</th>
                <th style="padding: 10px; text-align: left;">Release Date</th>
                <th style="padding: 10px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($movies as $movie): ?>
            <tr style="border-bottom: 1px solid #444;">
                <td style="padding: 10px;"><?php echo htmlspecialchars($movie['title']); ?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($movie['genre']); ?></td>
                <td style="padding: 10px;"><?php echo $movie['release_date']; ?></td>
                <td style="padding: 10px; text-align: right;">
                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="delete_id" value="<?php echo $movie['id']; ?>">
                        <button type="submit" class="btn" style="background: var(--error-color); padding: 5px 10px; font-size: 0.8rem;">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
