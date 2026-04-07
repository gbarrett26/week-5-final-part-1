<?php
session_start();
require_once 'dbconnect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db   = new Database();
$conn = $db->connect();

$semester = isset($_GET['semester']) ? $_GET['semester'] : 'Spring';

$stmt = $conn->prepare("SELECT * FROM courses WHERE semester = :sem");
$stmt->execute([':sem' => $semester]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - CourseReg</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">CourseReg</a>
        <div class="ms-auto">
            <a href="my_courses.php" class="btn btn-outline-light me-2">My Courses</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h3>
    <p class="text-muted">Browse and enroll in available courses.</p>

    <!-- Semester Filter -->
    <form method="GET" action="dashboard.php" class="mb-4">
        <div class="d-flex gap-2">
            <select name="semester" class="form-select w-auto">
                <option value="Spring"  <?= $semester === 'Spring'  ? 'selected' : '' ?>>Spring</option>
                <option value="Summer"  <?= $semester === 'Summer'  ? 'selected' : '' ?>>Summer</option>
                <option value="Fall"    <?= $semester === 'Fall'    ? 'selected' : '' ?>>Fall</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <!-- Course Table -->
    <table class="table table-bordered table-hover bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Course ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Semester</th>
                <th>Enrollment</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($courses as $course): ?>
            <tr>
                <td><?= htmlspecialchars($course['course_id']) ?></td>
                <td><?= htmlspecialchars($course['title']) ?></td>
                <td><?= htmlspecialchars($course['description']) ?></td>
                <td><?= htmlspecialchars($course['semester']) ?></td>
                <td><?= $course['current_enrollment'] ?> / <?= $course['max_enrollment'] ?></td>
                <td>
                    <a href="enroll.php?course_id=<?= $course['course_id'] ?>" class="btn btn-sm btn-success">
                        <?= $course['current_enrollment'] >= $course['max_enrollment'] ? 'Join Waitlist' : 'Enroll' ?>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($courses)): ?>
            <tr><td colspan="6" class="text-center">No courses available for this semester.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>