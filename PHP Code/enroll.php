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
$course_id = $_GET['course_id'] ?? '';
$message = '';
$type    = '';

if ($course_id) {
    // Fetch course
    $stmt = $conn->prepare("SELECT * FROM courses WHERE course_id = :cid");
    $stmt->execute([':cid' => $course_id]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($course) {
        // Check if already enrolled
        $check = $conn->prepare("SELECT * FROM enrollments 
                                 WHERE user_id = :uid AND course_id = :cid AND status = 'enrolled'");
        $check->execute([':uid' => $user_id, ':cid' => $course_id]);

        if ($check->rowCount() > 0) {
            $message = "You are already enrolled in this course.";
            $type    = "warning";
        } elseif ($course['current_enrollment'] < $course['max_enrollment']) {
            // Enroll student
            $enroll = $conn->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (:uid, :cid)");
            $enroll->execute([':uid' => $user_id, ':cid' => $course_id]);

            $update = $conn->prepare("UPDATE courses SET current_enrollment = current_enrollment + 1 
                                      WHERE course_id = :cid");
            $update->execute([':cid' => $course_id]);

            $message = "You have successfully enrolled in {$course['title']}!";
            $type    = "success";
        } else {
            // Add to waitlist
            $waitCheck = $conn->prepare("SELECT * FROM waitlist WHERE user_id = :uid AND course_id = :cid");
            $waitCheck->execute([':uid' => $user_id, ':cid' => $course_id]);

            if ($waitCheck->rowCount() > 0) {
                $message = "You are already on the waitlist for this course.";
                $type    = "warning";
            } else {
                $wait = $conn->prepare("INSERT INTO waitlist (user_id, course_id) VALUES (:uid, :cid)");
                $wait->execute([':uid' => $user_id, ':cid' => $course_id]);
                $message = "Course is full. You have been added to the waitlist for {$course['title']}.";
                $type    = "info";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enroll - CourseReg</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">CourseReg</a>
        <div class="ms-auto">
            <a href="dashboard.php" class="btn btn-outline-light me-2">Dashboard</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php if ($message): ?>
                <div class="alert alert-<?= $type ?>"><?= $message ?></div>
            <?php endif; ?>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            <a href="my_courses.php" class="btn btn-primary ms-2">View My Courses</a>
        </div>
    </div>
</div>
</body>
</html>