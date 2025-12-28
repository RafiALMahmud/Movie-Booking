<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireRole('admin');
require_once '../includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $genre = $_POST['genre'];
    $duration = $_POST['duration'];
    $release_date = $_POST['release_date'];
    $poster_path = '';

    // Handle File Upload
    if (isset($_FILES['poster_image']) && $_FILES['poster_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['poster_image']['tmp_name'];
        $fileName = $_FILES['poster_image']['name'];
        $fileSize = $_FILES['poster_image']['size'];
        $fileType = $_FILES['poster_image']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg', 'webp');
        if (in_array($fileExtension, $allowedfileExtensions)) {
            // Sanitize filename
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $uploadFileDir = 'd:/321/movie-booking/assets/images/';
            $dest_path = $uploadFileDir . $newFileName;

            if(move_uploaded_file($fileTmpPath, $dest_path)) {
                $poster_path = '/assets/images/' . $newFileName;
            } else {
                $message = 'Error moving uploaded file.';
            }
        } else {
            $message = 'Upload failed. Allowed file types: ' . implode(',', $allowedfileExtensions);
        }
    } else {
        $message = 'Please upload a poster image.';
    }

    // Insert into DB if upload successful
    if(!empty($title) && !empty($poster_path)) {
        $stmt = $pdo->prepare("INSERT INTO movies (title, description, genre, duration, release_date, poster_image) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $genre, $duration, $release_date, $poster_path])) {
            $message = "Movie added successfully!";
        } else {
            $message = "Error adding movie to database.";
        }
    }
}
?>

<div class="container mt-3">
    <h1>Add New Movie</h1>
    <div class="admin-nav" style="margin-bottom: 20px;">
        <a href="movies.php" class="btn btn-secondary">Back to List</a>
    </div>

    <?php if($message): ?>
        <div class="alert alert-<?php echo strpos($message, 'successfully') !== false ? 'success' : 'danger'; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" class="form-container" style="max-width: 600px;" enctype="multipart/form-data">
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Genre</label>
            <input type="text" name="genre" class="form-control" placeholder="e.g. Action, Drama">
        </div>
        <div class="form-group">
            <label>Duration (Minutes)</label>
            <input type="number" name="duration" class="form-control">
        </div>
        <div class="form-group">
            <label>Release Date</label>
            <input type="date" name="release_date" class="form-control">
        </div>
        <div class="form-group">
            <label>Poster Image (Upload)</label>
            <input type="file" name="poster_image" class="form-control" accept="image/*" required>
            <small class="text-muted">Allowed: jpg, jpeg, png, webp</small>
        </div>
         <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>
        <button type="submit" class="btn">Add Movie</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
