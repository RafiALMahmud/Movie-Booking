<?php
require_once '../config/db.php';
require_once '../auth/session.php';
requireRole('admin');
require_once '../includes/header.php';

$error = '';
$success = '';

// Handle Add User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        // Check email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$username, $email, $hash, $role])) {
                $success = ucfirst($role) . " added successfully.";
            } else {
                $error = "Failed to add user.";
            }
        }
    }
}

// Handle Delete User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    if ($delete_id == $_SESSION['user_id']) {
        $error = "You cannot delete yourself.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$delete_id]);
        $success = "User removed successfully.";
    }
}

// Fetch Users
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<div class="container mt-3">
    <h1>Manage Users & Managers</h1>
    
    <div class="admin-nav" style="margin-bottom: 20px; padding: 10px; background: #222; border-radius: 4px;">
        <a href="index.php" class="btn btn-secondary">Dashboard</a>
        <a href="movies.php" class="btn btn-secondary">Manage Movies</a>
        <a href="shows.php" class="btn btn-secondary">Manage Shows</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- Add User Form -->
    <div class="form-container" style="max-width: 100%; margin: 0 0 30px 0; background: #2c2c2c;">
        <h3>Add New User/Manager</h3>
        <form method="POST" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1; min-width: 200px;">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div style="flex: 1; min-width: 200px;">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div style="flex: 1; min-width: 200px;">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div style="width: 150px;">
                <label>Role</label>
                <select name="role" class="form-control">
                    <option value="user">User</option>
                    <option value="manager">Manager</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" name="add_user" class="btn">Add User</button>
        </form>
    </div>

    <!-- Users List -->
    <table style="width: 100%; border-collapse: collapse; background: #333; color: white;">
        <thead>
            <tr style="background: #222;">
                <th style="padding: 10px;">ID</th>
                <th style="padding: 10px;">Username</th>
                <th style="padding: 10px;">Email</th>
                <th style="padding: 10px;">Role</th>
                <th style="padding: 10px; text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr style="border-bottom: 1px solid #444;">
                <td style="padding: 10px;">#<?php echo $u['id']; ?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($u['username']); ?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($u['email']); ?></td>
                <td style="padding: 10px;">
                    <span style="padding: 4px 8px; border-radius: 4px; background: <?php echo $u['role'] === 'admin' ? '#e50914' : ($u['role'] === 'manager' ? '#ffa500' : '#46d369'); ?>; color: white;">
                        <?php echo ucfirst($u['role']); ?>
                    </span>
                </td>
                <td style="padding: 10px; text-align: right;">
                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');" style="display: inline;">
                        <input type="hidden" name="delete_id" value="<?php echo $u['id']; ?>">
                        <button type="submit" class="btn" style="background: var(--error-color); padding: 5px 10px; font-size: 0.8rem;">Delete</button>
                    </form>
                    <?php else: ?>
                        <span class="text-muted">Current</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
