<?php
require_once 'config/db.php';
require_once 'includes/header.php';

// Fetch all active shows grouped by Movie
$sql = "
    SELECT s.*, m.title as movie_title, m.poster_image, t.name as theatre_name, t.city
    FROM shows s
    JOIN movies m ON s.movie_id = m.id
    JOIN theatres t ON s.theatre_id = t.id
    WHERE s.status = 'active' AND s.show_time > NOW()
    ORDER BY s.show_time ASC
";
$stmt = $pdo->query($sql);
$shows = $stmt->fetchAll();

$grouped_shows = [];
foreach ($shows as $show) {
    if (!isset($grouped_shows[$show['movie_id']])) {
        $grouped_shows[$show['movie_id']] = [
            'title' => $show['movie_title'],
            'poster' => $show['poster_image'],
            'shows' => []
        ];
    }
    $grouped_shows[$show['movie_id']]['shows'][] = $show;
}
?>

<div class="container mt-3">
    <h1>Available Shows</h1>
    <p class="text-muted">Catch the latest movies at a theatre near you.</p>

    <?php if (empty($grouped_shows)): ?>
        <p>No shows scheduled at the moment.</p>
    <?php else: ?>
        <div style="display: grid; gap: 40px; margin-top: 30px;">
            <?php foreach ($grouped_shows as $movie_group): ?>
            <div style="background: #222; padding: 20px; border-radius: 12px; display: flex; gap: 20px; flex-wrap: wrap;">
                <img src="<?php echo htmlspecialchars($movie_group['poster']); ?>" style="width: 150px; height: 225px; object-fit: cover; border-radius: 8px;">
                <div style="flex: 1;">
                    <h2 style="margin-top: 0;"><?php echo htmlspecialchars($movie_group['title']); ?></h2>
                    
                    <div style="display: grid; gap: 10px; margin-top: 15px;">
                        <?php foreach ($movie_group['shows'] as $show): ?>
                        <div style="background: #333; padding: 10px 15px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong><?php echo htmlspecialchars($show['theatre_name']); ?></strong>
                                <span class="text-muted" style="font-size: 0.9rem;"> - <?php echo $show['city']; ?></span>
                                <div style="margin-top: 4px;">
                                    <?php echo date('D, M d', strtotime($show['show_time'])); ?> at <span style="color: var(--primary-color); font-weight: bold;"><?php echo date('h:i A', strtotime($show['show_time'])); ?></span>
                                </div>
                            </div>
                            <a href="user/booking.php?show_id=<?php echo $show['id']; ?>" class="btn" style="padding: 5px 15px; font-size: 0.9rem;">Book</a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
