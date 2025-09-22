<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Our Blog - MyBlog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
</head>
<body>
    <header>
        <nav class="bg-blue-600 text-white p-4">
            <div class="container mx-auto flex justify-between items-center">
                <a class="text-xl font-bold" href="index.php">MyBlog</a>
                <div class="space-x-4 hidden md:flex">
                    <a href="index.php" class="hover:text-gray-300">Home</a>
                    <a href="blogs.php" class="hover:text-gray-300">Blogs</a>
                    <a href="about.php" class="hover:text-gray-300">About Us</a>
                    <a href="contact.php" class="hover:text-gray-300">Contact Us</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="hover:text-gray-300">Dashboard</a>
                        <a href="logout.php" class="hover:text-gray-300">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="hover:text-gray-300">Login</a>
                        <a href="register.php" class="hover:text-gray-300">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <article class="card shadow">
            <div class="card-body p-5">
                <h1 class="card-title display-4 text-primary mb-3">Welcome to Our Blog</h1>
                <p class="text-muted mb-4"><i class="bi bi-person-circle me-2"></i>By Blogger1 on January 1, 2023</p>
                <div class="fs-5 lh-base">
                    <p>This is the first blog post on our platform. We're excited to share our thoughts and insights with you as we embark on this journey together.</p>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                </div>
            </div>
        </article>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p>&copy; 2025 MyBlog. All rights reserved.</p>
        </div>
    </footer>
    
</body>
</html>
