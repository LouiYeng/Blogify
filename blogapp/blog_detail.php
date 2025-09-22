<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: blogs.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT blogs.title, blogs.content, blogs.created_at, users.username FROM blogs JOIN users ON blogs.author_id = users.id WHERE blogs.id = ?");
$stmt->execute([$id]);
$blog = $stmt->fetch();

if (!$blog) {
    echo "Blog not found.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($blog['title']); ?> - MyBlog</title>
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
        <article class="bg-white p-8 rounded shadow">
            <h1 class="text-3xl font-bold text-blue-600 mb-4"><?php echo htmlspecialchars($blog['title']); ?></h1>
            <p class="text-gray-600 mb-6">By <?php echo htmlspecialchars($blog['username']); ?> on <?php echo $blog['created_at']; ?></p>
            <div class="text-lg leading-relaxed"><?php echo nl2br(htmlspecialchars($blog['content'])); ?></div>
        </article>
    </main>

    <footer class="bg-gray-800 text-white text-center py-4 mt-8">
        <div class="container mx-auto">
            <p>&copy; 2025 MyBlog. All rights reserved.</p>
        </div>
    </footer>
    
</body>
</html>
