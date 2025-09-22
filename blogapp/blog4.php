<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Future of Web Development - MyBlog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="index.php">MyBlog</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="blogs.php">Blogs</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle active" href="#" id="blogDropdown" role="button" data-bs-toggle="dropdown">
                                Blog Examples
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="blog1.php">Blog Example 1</a></li>
                                <li><a class="dropdown-item" href="blog2.php">Blog Example 2</a></li>
                                <li><a class="dropdown-item" href="blog3.php">Blog Example 3</a></li>
                                <li><a class="dropdown-item active" href="blog4.php">Blog Example 4</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                        <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                    </ul>
                    <ul class="navbar-nav">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                            <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <article class="card shadow">
            <div class="card-body p-5">
                <h1 class="card-title display-4 text-info mb-3">Future of Web Development</h1>
                <p class="text-muted mb-4"><i class="bi bi-person-circle me-2"></i>By Blogger1 on April 1, 2023</p>
                <div class="fs-5 lh-base">
                    <p>Discussing the exciting upcoming trends that will shape the future of web development.</p>
                    <p>From revolutionary new frameworks to cutting-edge emerging technologies, we're exploring what the coming years hold for web developers and digital creators. The landscape is evolving rapidly, bringing both unprecedented opportunities and new challenges that will redefine how we build and interact with the web.</p>
                    <p>As we stand on the brink of these technological advancements, staying informed and adaptable becomes crucial. The future of web development promises to be more dynamic, more accessible, and more innovative than ever before.</p>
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
