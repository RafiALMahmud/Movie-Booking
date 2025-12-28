<?php
require_once '../config/db.php';
require_once '../auth/session.php'; // Only start session, don't force login yet
require_once '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: ../index.php");
    exit();
}

$movie_id = $_GET['id'];

// Fetch Movie Details
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$movie_id]);
$movie = $stmt->fetch();

if (!$movie) {
    echo "Movie not found.";
    require_once '../includes/footer.php';
    exit();
}

// Fetch Active Shows
// Group by Theatre? Or just list? Let's Group by Date then Theatre.
// Simple list ordered by time for now.
$stmt = $pdo->prepare("
    SELECT s.*, t.name as theatre_name, t.location, t.city
    FROM shows s
    JOIN theatres t ON s.theatre_id = t.id
    WHERE s.movie_id = ? AND s.status = 'active' AND s.show_time > DATE_SUB(NOW(), INTERVAL 2 HOUR)
    ORDER BY s.show_time ASC
");
$stmt->execute([$movie_id]);
$shows = $stmt->fetchAll();

// Handle Review Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    requireLogin(); // Enforce login for reviews
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, movie_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $movie_id, $rating, $comment]);
    
    // Update Movie Rating Average (Simple logic)
    $avg = $pdo->prepare("SELECT AVG(rating) FROM reviews WHERE movie_id = ?");
    $avg->execute([$movie_id]);
    $newRating = $avg->fetchColumn();
    $pdo->prepare("UPDATE movies SET rating = ? WHERE id = ?")->execute([$newRating, $movie_id]);
    
    echo "<script>window.location.href='movie.php?id=$movie_id';</script>";
}

// Fetch Reviews
$stmt = $pdo->prepare("
    SELECT r.*, u.username 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.movie_id = ? 
    ORDER BY r.created_at DESC
");
$stmt->execute([$movie_id]);
$reviews = $stmt->fetchAll();
?>

<div class="container mt-3">
    <!-- Movie Info -->
    <div style="display: flex; gap: 30px; background: #222; padding: 20px; border-radius: 8px; flex-wrap: wrap;">
        <img src="<?php echo htmlspecialchars($movie['poster_image']); ?>" style="width: 250px; border-radius: 8px;">
        <div style="flex: 1;">
            <h1 style="font-size: 2.5rem;"><?php echo htmlspecialchars($movie['title']); ?></h1>
            <p class="text-muted"><?php echo htmlspecialchars($movie['genre']); ?> | <?php echo $movie['duration']; ?> mins | <?php echo $movie['release_date']; ?></p>
            <div style="margin: 15px 0;">
                <span style="font-size: 1.5rem; color: #ffd700;">★ <?php echo number_format($movie['rating'], 1); ?></span>
            </div>
            <p><?php echo nl2br(htmlspecialchars($movie['description'])); ?></p>
        </div>
    </div>

    <!-- Shows -->
    <div class="mt-3">
        <h2>Showtimes</h2>
        <?php if(empty($shows)): ?>
            <p>No active shows found for this movie.</p>
        <?php else: ?>
            <div style="display: grid; gap: 15px;">
                <?php foreach ($shows as $show): ?>
                <div style="background: #333; padding: 15px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 style="margin: 0;"><?php echo htmlspecialchars($show['theatre_name']); ?></h3>
                        <p class="text-muted" style="margin: 5px 0 0 0;"><?php echo $show['city']; ?></p>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 1.2rem; font-weight: bold; margin-bottom: 5px;">
                            <?php echo date('D, M d h:i A', strtotime($show['show_time'])); ?>
                        </div>
                        <a href="booking.php?show_id=<?php echo $show['id']; ?>" class="btn">Book Tickets</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Reviews -->
    <div class="mt-3" style="margin-top: 50px;">
        <h2>Reviews</h2>
        
        <?php if(isset($_SESSION['user_id'])): ?>
        <form method="POST" style="background: #222; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h4>Write a Review</h4>
            <div class="form-group">
                <label>Rating</label>
                <select name="rating" class="form-control" style="width: 100px;">
                    <option value="5">5 Stars</option>
                    <option value="4">4 Stars</option>
                    <option value="3">3 Stars</option>
                    <option value="2">2 Stars</option>
                    <option value="1">1 Star</option>
                </select>
            </div>
            <div class="form-group">
                <textarea name="comment" class="form-control" placeholder="Your review..." required></textarea>
            </div>
            <button type="submit" name="submit_review" class="btn">Submit Review</button>
        </form>
        <?php else: ?>
            <p><a href="../login.php">Login</a> to write a review.</p>
        <?php endif; ?>

        <div>
            <?php foreach ($reviews as $rev): ?>
            <div style="border-bottom: 1px solid #444; padding: 15px 0;">
                <div style="display: flex; justify-content: space-between;">
                    <strong><?php echo htmlspecialchars($rev['username']); ?></strong>
                    <span style="color: #ffd700;">★ <?php echo $rev['rating']; ?></span>
                </div>
                <p style="margin-top: 5px;"><?php echo htmlspecialchars($rev['comment']); ?></p>
                <small class="text-muted"><?php echo $rev['created_at']; ?></small>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
