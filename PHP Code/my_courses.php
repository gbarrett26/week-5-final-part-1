<?php
session_start();
require_once 'dbconnect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db      = new Database();
$conn    = $db->connect();
$user_id = $_SESSION['user_id'];

// Fetch enrolled courses
$enrolled = $conn->prepare("
    SELECT c.*, e.enrollment_id 
    FROM enrollments e
    JOIN courses c ON e.course_id = c.course_id
    WHERE e.user_id = :uid AND e.status = 'enrolled'
");
$enrolled->execute([':uid' => $user_id]);
$my_courses = $enrolled->fetchAll(PDO::FETCH_ASSOC);

// Fetch waitlisted courses
$waitlisted = $conn->prepare("
    SELECT c.*, w.waitlist_id,
    (SELECT COUNT(*) FROM waitlist w2 
     WHERE w2.course_id = w.course_id AND w2.waitlist_id <= w.waitlist_id) AS position
    FROM waitlist w
    JOIN courses c ON w.course_id = c.course_id
    WHERE w.user_id = :uid
");
$waitlisted->execute([':uid' => $user_id]);
$waitlist_courses = $waitlisted->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Courses - CourseReg</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">CourseReg</a>
        <div class="ms-auto">
            <a href="dashboard.php" class="btn btn-outline-light me-2">Browse Courses</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3>My Enrolled Courses</h3>
    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Course ID</th>
                <th>Title</th>
                <th>Semester</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($my_courses as $course): ?>
            <tr>
                <td><?= htmlspecialchars($course['course_id']) ?></td>
                <td><?= htmlspecialchars($course['title']) ?></td>
                <td><?= htmlspecialchars($course['semester']) ?></td>
                <td>
                    <a href="cancel.php?enrollment_id=<?= $course['enrollment_id'] ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Cancel this enrollment?')">Cancel</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($my_courses)): ?>
            <tr><td colspan="4" class="text-center">You are not enrolled in any courses.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <h3 class="mt-5">My Waitlisted Courses</h3>
    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Course ID</th>
                <th>Title</th>
                <th>Semester</th>
                <th>Waitlist Position</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($waitlist_courses as $course): ?>
            <tr>
                <td><?= htmlspecialchars($course['course_id']) ?></td>
                <td><?= htmlspecialchars($course['title']) ?></td>
                <td><?= htmlspecialchars($course['semester']) ?></td>
                <td>#<?= $course['position'] ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($waitlist_courses)): ?>
            <tr><td colspan="4" class="text-center">You are not on any waitlists.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>