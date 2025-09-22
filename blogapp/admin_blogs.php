<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle blog deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $blog_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
    $stmt->execute([$blog_id]);
    header("Location: admin_blogs.php?deleted=1");
    exit;
}

// Get all blogs with author information
$stmt = $pdo->query("SELECT blogs.id, blogs.title, blogs.created_at, blogs.updated_at, users.username FROM blogs JOIN users ON blogs.author_id = users.id ORDER BY blogs.created_at DESC");
$blogs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blogs - MyBlog Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
            <div class="container">
                <a class="navbar-brand" href="index.php">MyBlog - Admin</a>
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="admin_dashboard.php">Dashboard</a>
                    <a class="nav-link" href="logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-danger">Manage Blogs</h1>
            <a href="admin_add_blog.php" class="btn btn-success">Add New Blog</a>
        </div>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>Blog deleted successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Created</th>
                                <th>Updated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($blogs as $blog): ?>
                                <tr>
                                    <td><?php echo $blog['id']; ?></td>
                                    <td>
                                        <a href="blog_detail.php?id=<?php echo $blog['id']; ?>" class="text-decoration-none">
                                            <?php echo htmlspecialchars($blog['title']); ?>
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($blog['username']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($blog['created_at'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($blog['updated_at'])); ?></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="blog_detail.php?id=<?php echo $blog['id']; ?>"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                            <a href="admin_blogs.php?delete=<?php echo $blog['id']; ?>"
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Are you sure you want to delete this blog?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (empty($blogs)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-journal-x text-muted fs-1 mb-3"></i>
                        <h5 class="text-muted">No blogs found</h5>
                        <p class="text-muted">There are no blogs in the system yet.</p>
                        <a href="admin_add_blog.php" class="btn btn-primary">Create First Blog</a>
                    </div>
                <?php endif; ?>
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
