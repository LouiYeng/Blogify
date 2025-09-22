<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'blogger') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // Validation
    if (empty($title)) $errors[] = "Blog title is required.";
    if (empty($content)) $errors[] = "Blog content is required.";

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO blogs (title, content, author_id) VALUES (?, ?, ?)");
        try {
            $stmt->execute([$title, $content, $user_id]);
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
    <title>Write New Blog - MyBlog Blogger</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-success">
            <div class="container">
                <a class="navbar-brand" href="index.php">MyBlog - Blogger</a>
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="blogger_dashboard.php">Dashboard</a>
                    <a class="nav-link" href="blogger_blogs.php">My Blogs</a>
                    <a class="nav-link" href="logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h2 class="card-title mb-0">
                            <i class="bi bi-pencil-square me-2"></i>Write New Blog
                        </h2>
                    </div>
                    <div class="card-body">
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle-fill me-2"></i>Blog published successfully!
                                <a href="blogger_blogs.php" class="alert-link">View your blogs</a>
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
                                <input type="text" id="title" name="title" class="form-control" placeholder="Enter an engaging title..." required>
                            </div>

                            <div class="mb-3">
                                <label for="content" class="form-label">Blog Content:</label>
                                <textarea id="content" name="content" class="form-control" rows="15"
                                          placeholder="Share your thoughts, stories, and insights..." required></textarea>
                                <div class="form-text">
                                    You can use basic HTML formatting if needed.
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-send me-2"></i>Publish Blog
                                </button>
                                <a href="blogger_blogs.php" class="btn btn-outline-secondary">Cancel</a>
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
