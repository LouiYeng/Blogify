<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - MyBlog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-info">
            <div class="container">
                <a class="navbar-brand" href="index.php">MyBlog - Client</a>
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="index.php">Home</a>
                    <a class="nav-link" href="logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <h1 class="text-center mb-4 text-info">Client Dashboard</h1>
        <p class="text-center mb-5">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>

        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-body">
                        <h5 class="card-title text-success">Browse Blogs</h5>
                        <div class="row">
                            <div class="col-sm-6 mb-2">
                                <a href="blogs.php" class="btn btn-outline-success btn-sm w-100">View All Blogs</a>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <a href="blog1.php" class="btn btn-outline-success btn-sm w-100">Blog Example 1</a>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <a href="blog2.php" class="btn btn-outline-success btn-sm w-100">Blog Example 2</a>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <a href="blog3.php" class="btn btn-outline-success btn-sm w-100">Blog Example 3</a>
                            </div>
                            <div class="col-sm-6 mb-2">
                                <a href="blog4.php" class="btn btn-outline-success btn-sm w-100">Blog Example 4</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Contact</h5>
                        <a href="contact.php" class="btn btn-outline-primary btn-sm w-100">Contact Us</a>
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
