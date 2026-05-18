<?php
// ── Database connection ──────────────────────────────────
$host   = "localhost";
$user   = "root";
$pass   = "";           // XAMPP default: no password
$dbname = "coursetrack";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("<h2 style='color:red;font-family:sans-serif'>Database connection failed: " 
        . $conn->connect_error 
        . "<br><br>Make sure XAMPP MySQL is running and you imported coursetrack.sql in phpMyAdmin.</h2>");
}

$conn->set_charset("utf8mb4");

// ── Session helper ────────────────────────────────────────
session_start();

function isLoggedIn() {
    return isset($_SESSION['username']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function currentUser() {
    return $_SESSION['username'] ?? 'guest';
}

// ── Activity log helper ───────────────────────────────────
function logActivity($conn, $username, $action, $entity_type, $entity_id, $details) {
    $stmt = $conn->prepare(
        "INSERT INTO activity_logs (username, action, entity_type, entity_id, details) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssds", $username, $action, $entity_type, $entity_id, $details);
    $stmt->execute();
    $stmt->close();
}

// ── Flash message helpers ─────────────────────────────────
function setFlash($type, $msg) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_msg']  = $msg;
}

function getFlash() {
    if (isset($_SESSION['flash_msg'])) {
        $type = $_SESSION['flash_type'];
        $msg  = $_SESSION['flash_msg'];
        unset($_SESSION['flash_type'], $_SESSION['flash_msg']);
        return ['type' => $type, 'msg' => $msg];
    }
    return null;
}
?>
