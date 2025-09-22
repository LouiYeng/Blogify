<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - MyBlog</title>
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
        <section class="bg-gray-100 p-8 rounded-lg mb-8 text-center">
            <h1 class="text-4xl font-bold text-blue-600 mb-4">About Us</h1>
            <p class="text-lg text-gray-700">Learn more about MyBlog and our mission to connect writers and readers worldwide.</p>
        </section>

        <section class="mb-8">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-center mb-4 text-2xl font-bold text-green-600">Our Story</h2>
                <div class="bg-white p-6 rounded shadow">
                    <p class="text-lg mb-4">MyBlog is a vibrant platform dedicated to sharing knowledge and insights through quality blog content. We believe in the power of words to inspire, educate, and connect people from all walks of life.</p>
                    <p class="text-gray-700">Our mission is to create a welcoming space where writers can express their thoughts and readers can discover new perspectives. Whether you're a seasoned blogger or just starting your writing journey, MyBlog is here to support your creative endeavors.</p>
                </div>
            </div>
        </section>

        <section class="mb-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                <div class="bg-white p-6 rounded shadow">
                    <div class="text-blue-600 text-4xl mb-4">✏️</div>
                    <h5 class="font-bold mb-2">Write & Share</h5>
                    <p class="text-gray-700">Express your thoughts and share your expertise with our global community.</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <div class="text-green-600 text-4xl mb-4">👥</div>
                    <h5 class="font-bold mb-2">Connect</h5>
                    <p class="text-gray-700">Build meaningful connections with like-minded individuals and fellow writers.</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <div class="text-yellow-600 text-4xl mb-4">💡</div>
                    <h5 class="font-bold mb-2">Learn & Grow</h5>
                    <p class="text-gray-700">Discover new ideas and expand your knowledge through diverse perspectives.</p>
                </div>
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
