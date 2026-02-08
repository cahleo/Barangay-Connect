<?php
include 'db.php';
session_start();

$id = $_POST['id'];

$stmt = $conn->prepare("DELETE FROM feedback_v1 WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

if (isset($_SESSION['admin_username'])) {
    $action = "Deleted feedback ID $id";
    $log = $conn->prepare(
      "INSERT INTO barangay_logs (action, admin_username) VALUES (?,?)"
    );
    $log->bind_param("ss", $action, $_SESSION['admin_username']);
    $log->execute();
}

echo "deleted";
