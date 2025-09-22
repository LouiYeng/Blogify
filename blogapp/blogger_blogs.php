<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'blogger') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle blog deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $blog_id = $_GET['delete'];
    // Ensure the blog belongs to the current user
    $stmt = $pdo->prepare("SELECT author_id FROM blogs WHERE id = ?");
    $stmt->execute([$blog_id]);
    $blog = $stmt->fetch();

    if ($blog && $blog['author_id'] == $user_id) {
        $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
        $stmt->execute([$blog_id]);
        header("Location: blogger_blogs.php?deleted=1");
        exit;
    }
}

// Get user's blogs
$stmt = $pdo->prepare("SELECT id, title, created_at, updated_at FROM blogs WHERE author_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$blogs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blogs - MyBlog Blogger</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-success">
            <div class="container">
                <a class="navbar-brand" href="index.php">MyBlog - Blogger</a>
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="blogger_dashboard.php">Dashboard</a>
                    <a class="nav-link" href="logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-success">My Blogs</h1>
            <a href="blogger_add_blog.php" class="btn btn-success">Write New Blog</a>
        </div>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>Blog deleted successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php foreach ($blogs as $blog): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="blog_detail.php?id=<?php echo $blog['id']; ?>" class="text-decoration-none text-success">
                                    <?php echo htmlspecialchars($blog['title']); ?>
                                </a>
                            </h5>
                            <p class="card-text text-muted">
                                <small>Created: <?php echo date('M d, Y', strtotime($blog['created_at'])); ?></small><br>
                                <small>Updated: <?php echo date('M d, Y', strtotime($blog['updated_at'])); ?></small>
                            </p>
                            <div class="d-flex gap-2">
                                <a href="blog_detail.php?id=<?php echo $blog['id']; ?>" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-eye"></i> View
                                </a>
                                <a href="blogger_blogs.php?delete=<?php echo $blog['id']; ?>"
                                   class="btn btn-outline-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to delete this blog?')">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($blogs)): ?>
            <div class="text-center py-5">
                <i class="bi bi-journal-x text-muted fs-1 mb-3"></i>
                <h5 class="text-muted">No blogs yet</h5>
                <p class="text-muted">You haven't written any blogs yet. Start sharing your thoughts!</p>
                <a href="blogger_add_blog.php" class="btn btn-success">Write Your First Blog</a>
            </div>
        <?php endif; ?>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p>&copy; 2025 MyBlog. All rights reserved.</p>
        </div>
    </footer>
    
</body>
</html>
