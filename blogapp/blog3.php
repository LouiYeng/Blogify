<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Success Story - MyBlog</title>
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
                                <li><a class="dropdown-item active" href="blog3.php">Blog Example 3</a></li>
                                <li><a class="dropdown-item" href="blog4.php">Blog Example 4</a></li>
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
                <h1 class="card-title display-4 text-warning mb-3">Client Success Story</h1>
                <p class="text-muted mb-4"><i class="bi bi-person-circle me-2"></i>By Blogger1 on March 1, 2023</p>
                <div class="fs-5 lh-base">
                    <p>How our client achieved remarkable success through our comprehensive services and strategic partnership.</p>
                    <p>This detailed case study showcases the transformative journey of one of our valued clients, highlighting the real results and exceptional satisfaction that comes from our collaborative approach. From initial consultation to final implementation, every step was designed to maximize success and deliver outstanding outcomes.</p>
                    <p>The client's story serves as an inspiring example of what can be accomplished when vision meets expertise, dedication meets opportunity, and partnership meets results. Their success is not just a testament to their own capabilities, but also to the power of meaningful collaboration.</p>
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
