<?php
session_start();
include 'db.php'; 


if (isset($_SESSION['admin_username'])) {
    $action = "Admin logged out";
    $stmt = $conn->prepare(
        "INSERT INTO barangay_logs (action, admin_username) VALUES (?,?)"
    );
    $stmt->bind_param("ss", $action, $_SESSION['admin_username']);
    $stmt->execute();
}

session_destroy();
header("Location: login.php");
exit();
