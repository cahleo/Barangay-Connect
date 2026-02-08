<?php
include 'db.php';
session_start();

$action = $_POST['action'] ?? '';
$admin = $_SESSION['admin_username'] ?? 'admin';

if($action !== ''){
  $stmt = $conn->prepare(
    "INSERT INTO barangay_logs (action, admin_username) VALUES (?,?)"
  );
  $stmt->bind_param("ss", $action, $admin);
  $stmt->execute();
}
