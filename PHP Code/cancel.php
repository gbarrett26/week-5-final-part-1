<?php
session_start();
require_once 'dbconnect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db            = new Database();
$conn          = $db->connect();
$user_id       = $_SESSION['user_id'];
$enrollment_id = $_GET['enrollment_id'] ?? '';

if ($enrollment_id) {
    // Get enrollment record
    $stmt = $conn->prepare("SELECT * FROM enrollments WHERE enrollment_id = :eid AND user_id = :uid");
    $stmt->execute([':eid' => $enrollment_id, ':uid' => $user_id]);
    $enrollment = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($enrollment) {
        $course_id = $enrollment['course_id'];

        // Cancel the enrollment
        $cancel = $conn->prepare("UPDATE enrollments SET status = 'cancelled' WHERE enrollment_id = :eid");
        $cancel->execute([':eid' => $enrollment_id]);

        // Decrease course enrollment count
        $update = $conn->prepare("UPDATE courses SET current_enrollment = current_enrollment - 1 
                                  WHERE course_id = :cid");
        $update->execute([':cid' => $course_id]);

        // Check waitlist for next student
        $next = $conn->prepare("SELECT * FROM waitlist WHERE course_id = :cid 
                                ORDER BY date_added ASC LIMIT 1");
        $next->execute([':cid' => $course_id]);
        $nextStudent = $next->fetch(PDO::FETCH_ASSOC);

        if ($nextStudent) {
            // Enroll the next waitlisted student
            $enroll = $conn->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (:uid, :cid)");
            $enroll->execute([':uid' => $nextStudent['user_id'], ':cid' => $course_id]);

            // Update course count back up
            $conn->prepare("UPDATE courses SET current_enrollment = current_enrollment + 1 
                            WHERE course_id = :cid")
                 ->execute([':cid' => $course_id]);

            // Remove from waitlist
            $conn->prepare("DELETE FROM waitlist WHERE waitlist_id = :wid")
                 ->execute([':wid' => $nextStudent['waitlist_id']]);
        }
    }
}

header("Location: my_courses.php");
exit;
?>
