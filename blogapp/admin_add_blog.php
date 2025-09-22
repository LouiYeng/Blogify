<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$errors = [];
$success = false;

// Get all users for author selection
$users_stmt = $pdo->query("SELECT id, username FROM users ORDER BY username");
$users = $users_stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $author_id = $_POST['author_id'];

    // Validation
    if (empty($title)) $errors[] = "Blog title is required.";
    if (empty($content)) $errors[] = "Blog content is required.";
    if (empty($author_id) || !is_numeric($author_id)) $errors[] = "Please select a valid author.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO blogs (title, content, author_id) VALUES (?, ?, ?)");
        try {
            $stmt->execute([$title, $content, $author_id]);
            $success = true;
        } catch (PDOException $e) {
            $errors[] = "Error creating blog: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Blog - MyBlog Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
            <div class="container">
                <a class="navbar-brand" href="index.php">MyBlog - Admin</a>
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="admin_dashboard.php">Dashboard</a>
                    <a class="nav-link" href="admin_blogs.php">Manage Blogs</a>
                    <a class="nav-link" href="logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        <h2 class="card-title mb-0">Add New Blog</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle-fill me-2"></i>Blog created successfully!
                                <a href="admin_blogs.php" class="alert-link">View all blogs</a>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="title" class="form-label">Blog Title:</label>
                                <input type="text" id="title" name="title" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="author_id" class="form-label">Author:</label>
                                <select id="author_id" name="author_id" class="form-select" required>
                                    <option value="">Select an author</option>
                                    <?php foreach ($users as $user): ?>
                                        <option value="<?php echo $user['id']; ?>">
                                            <?php echo htmlspecialchars($user['username']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="content" class="form-label">Blog Content:</label>
                                <textarea id="content" name="content" class="form-control" rows="10" required></textarea>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-danger">Create Blog</button>
                                <a href="admin_blogs.php" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p>&copy; 2025 MyBlog. All rights reserved.</p>
        </div>
    </footer>
    
</body>
</html>
