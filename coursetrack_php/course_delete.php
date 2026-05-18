<?php
require_once 'includes/db.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($course) {
    $name = $course['course_name'];
    $del = $conn->prepare("DELETE FROM courses WHERE id = ?");
    $del->bind_param("i", $id);
    $del->execute();
    $del->close();

    logActivity($conn, currentUser(), 'DELETE', 'course', $id,
        "Deleted course ID $id \"$name\" (and all its classes via CASCADE).");

    setFlash('success', "Course \"$name\" deleted.");
} else {
    setFlash('error', 'Course not found.');
}

header("Location: courses.php"); exit();
?>
