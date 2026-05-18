<?php
require_once 'includes/db.php';
requireLogin();

$username = currentUser();
logActivity($conn, $username, 'LOGOUT', 'user', null, "User \"$username\" logged out.");

session_destroy();
header("Location: login.php");
exit();
?>
