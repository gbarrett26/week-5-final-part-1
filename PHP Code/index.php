<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Registration System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero {
            background: linear-gradient(135deg, #003366, #0066cc);
            color: white;
            padding: 100px 0;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">CourseReg</a>
        <div class="ms-auto">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn btn-outline-light me-2">Dashboard</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light me-2">Login</a>
                <a href="register.php" class="btn btn-primary">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Online Course Registration</h1>
        <p class="lead mt-3">Browse and enroll in courses across Spring, Summer, and Fall semesters.</p>
        <a href="register.php" class="btn btn-light btn-lg mt-3 me-2">Get Started</a>
        <a href="login.php" class="btn btn-outline-light btn-lg mt-3">Login</a>
    </div>
</div>

<!-- Features Section -->
<div class="container my-5">
    <div class="row text-center">
        <div class="col-md-4">
            <div class="card p-4 shadow-sm h-100">
                <h4>📚 Browse Courses</h4>
                <p>View all available courses by semester and find the right fit for you.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 shadow-sm h-100">
                <h4>✅ Easy Enrollment</h4>
                <p>Enroll instantly or join a waitlist if a course is full.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 shadow-sm h-100">
                <h4>🔔 Waitlist Alerts</h4>
                <p>Get notified automatically when a spot opens up in your desired course.</p>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">&copy; 2026 CourseReg. All rights reserved.</p>
</footer>

</body>
</html>