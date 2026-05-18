<?php
require_once 'includes/db.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM classes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$cls = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($cls) {
    $code = $cls['class_code'];
    $del = $conn->prepare("DELETE FROM classes WHERE id = ?");
    $del->bind_param("i", $id);
    $del->execute();
    $del->close();

    logActivity($conn, currentUser(), 'DELETE', 'class', $id,
        "Deleted class ID $id \"$code\".");

    setFlash('success', "Class \"$code\" deleted.");
} else {
    setFlash('error', 'Class not found.');
}

header("Location: classes.php"); exit();
?>
