<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'blogger') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogger Dashboard - MyBlog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-success">
            <div class="container">
                <a class="navbar-brand" href="index.php">MyBlog - Blogger</a>
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="index.php">Home</a>
                    <a class="nav-link" href="logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <h1 class="text-center mb-4 text-success">Blogger Dashboard</h1>
        <p class="text-center mb-5">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-body">
                        <h5 class="card-title text-primary">My Blogs</h5>
                        <ul class="list-unstyled">
                            <li><a href="blogger_blogs.php" class="btn btn-outline-primary btn-sm mb-2">View My Blogs</a></li>
                            <li><a href="blogger_add_blog.php" class="btn btn-outline-primary btn-sm">Create New Blog</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-body">
                        <h5 class="card-title text-info">Statistics</h5>
                        <ul class="list-unstyled">
                            <li><strong>My Blogs:</strong> <?php echo $pdo->query("SELECT COUNT(*) FROM blogs WHERE author_id = $user_id")->fetchColumn(); ?></li>
                        </ul>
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
