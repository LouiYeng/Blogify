<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Blogs - MyBlog</title>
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

    <main class="container mx-auto my-8">
        <h1 class="text-center mb-4 text-2xl font-bold text-blue-600">All Blogs</h1>
        <section class="blogs-list">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php
                $stmt = $pdo->query("SELECT blogs.id, blogs.title, blogs.content, blogs.created_at, users.username FROM blogs JOIN users ON blogs.author_id = users.id ORDER BY blogs.created_at DESC");
                while ($blog = $stmt->fetch()) {
                    echo "<div class='bg-white p-4 rounded shadow'>";
                    echo "<h5 class='font-bold mb-2'><a href='blog_detail.php?id=" . $blog['id'] . "' class='text-blue-600 hover:text-blue-800 no-underline'>" . htmlspecialchars($blog['title']) . "</a></h5>";
                    echo "<p class='text-gray-600 text-sm mb-2'>By " . htmlspecialchars($blog['username']) . " on " . $blog['created_at'] . "</p>";
                    echo "<p class='text-gray-700'>" . substr(htmlspecialchars($blog['content']), 0, 150) . "...</p>";
                    echo "</div>";
                }
                ?>
            </div>
        </section>
    </main>

    <footer class="bg-gray-800 text-white text-center py-4 mt-8">
        <div class="container mx-auto">
            <p>&copy; 2025 MyBlog. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
