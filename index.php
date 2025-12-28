<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$search = $_GET['search'] ?? '';
$selected_genre = $_GET['genre'] ?? '';

// Fetch distinct genres for the dropdown
$genreQuery = $pdo->query("SELECT DISTINCT genre FROM movies");
$allGenres = [];
while ($row = $genreQuery->fetch(PDO::FETCH_ASSOC)) {
    $genres = explode(',', $row['genre']);
    foreach ($genres as $g) {
        $allGenres[] = trim($g);
    }
}
$allGenres = array_unique($allGenres);
sort($allGenres);

// Build Movie Query
$sql = "SELECT * FROM movies WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND title LIKE ?";
    $params[] = "%$search%";
}

if ($selected_genre) {
    $sql .= " AND genre LIKE ?";
    $params[] = "%$selected_genre%";
}

$sql .= " ORDER BY release_date DESC"; // Default sort
// $sql .= " ORDER BY CASE WHEN title LIKE ? THEN 1 ELSE 2 END, title"; // Improved sort relevance if needed

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$movies = $stmt->fetchAll();
?>

<div class="hero" style="background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), url('https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&q=80&w=1450'); height: 450px; display: flex; align-items: center; justify-content: center; background-size: cover; margin-bottom: 50px;">
    <div class="text-center container">
        <h1 style="font-size: 3.5rem; margin-bottom: 15px; font-weight: 700; background: linear-gradient(to right, #fff, #ccc); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Experience Movies Like Never Before</h1>
        <p style="font-size: 1.1rem; margin-bottom: 35px; color: var(--text-muted); max-width: 600px; margin-left: auto; margin-right: auto;">Discover the latest blockbusters, choose your favorite seats, and book tickets in seconds.</p>
        
        <form id="searchForm" method="GET" action="index.php" style="display: flex; gap: 15px; justify-content: center; max-width: 700px; margin: 0 auto; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 200px;">
                <input type="text" name="search" class="form-control" placeholder="Search movies..." value="<?php echo htmlspecialchars($search); ?>" style="height: 50px;">
            </div>
            
            <div style="width: 200px;">
                <select name="genre" class="form-control" style="height: 50px;">
                    <option value="">All Genres</option>
                    <?php foreach ($allGenres as $g): ?>
                        <option value="<?php echo htmlspecialchars($g); ?>" <?php echo $selected_genre === $g ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($g); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="btn" style="height: 50px; padding: 0 40px; font-size: 1.1rem;">Search</button>
            
            <?php if($search || $selected_genre): ?>
                <a href="index.php" class="btn btn-secondary" style="height: 50px; display: inline-flex; align-items: center; text-decoration: none;">Clear</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px;">
        <h2 style="font-size: 2rem; font-weight: 600;">Now Showing</h2>
        <p class="text-muted"><?php echo count($movies); ?> Movies Found</p>
    </div>
    
    <div class="movie-grid">
        <?php foreach ($movies as $movie): ?>
        <div class="movie-card">
            <img src="<?php echo htmlspecialchars($movie['poster_image']); ?>" alt="Poster" style="width: 100%; height: 380px; object-fit: cover; border-radius: 20px 20px 0 0;">
            <div style="padding: 20px;">
                <h3 style="font-size: 1.1rem; margin-bottom: 8px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($movie['title']); ?></h3>
                <p class="text-muted" style="font-size: 0.85rem; margin-bottom: 15px;"><?php echo htmlspecialchars($movie['genre']); ?></p>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #ffd700; font-weight: 600; font-size: 0.95rem;">★ <?php echo number_format($movie['rating'], 1); ?></span>
                    <a href="/user/movie.php?id=<?php echo $movie['id']; ?>" class="btn" style="padding: 6px 18px; font-size: 0.85rem;">Book Now</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php if(empty($movies)): ?>
        <div class="text-center" style="padding: 100px 0;">
            <p class="text-muted" style="font-size: 1.2rem;">No movies found matching your search.</p>
            <a href="/index.php" class="btn mt-3 btn-secondary">Clear Search</a>
        </div>
    <?php endif; ?>
</div>

<style>
/* Local refinements */
</style>

<?php require_once 'includes/footer.php'; ?>
