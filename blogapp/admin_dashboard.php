<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MyBlog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
</head>
<body>
    <header>
        <nav class="bg-blue-600 text-white p-4">
            <div class="container mx-auto flex justify-between items-center">
                <a class="text-xl font-bold" href="index.php">MyBlog - Admin</a>
                <div class="space-x-4">
                    <a href="index.php" class="hover:text-gray-300">Home</a>
                    <a href="logout.php" class="hover:text-gray-300">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <h1 class="text-center mb-4 text-danger">Admin Dashboard</h1>
        <p class="text-center mb-5">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Manage Users</h5>
                        <ul class="list-unstyled">
                            <li><a href="admin_users.php" class="btn btn-outline-primary btn-sm mb-2">View All Users</a></li>
                            <li><a href="admin_add_user.php" class="btn btn-outline-primary btn-sm">Add New User</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-body">
                        <h5 class="card-title text-success">Manage Blogs</h5>
                        <ul class="list-unstyled">
                            <li><a href="admin_blogs.php" class="btn btn-outline-success btn-sm mb-2">View All Blogs</a></li>
                            <li><a href="admin_add_blog.php" class="btn btn-outline-success btn-sm">Add New Blog</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-body">
                        <h5 class="card-title text-info">System Statistics</h5>
                        <ul class="list-unstyled">
                            <li><strong>Total Users:</strong> <?php echo $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(); ?></li>
                            <li><strong>Total Blogs:</strong> <?php echo $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn(); ?></li>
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
