<?php
include 'db.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM feedback WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
        <title>View Feedback</title>
<style>
        body { font-family:Arial; background:#f4f6f8; padding:20px; }
        .box { background:#fff; padding:20px; border-radius:8px; }
</style>
</head>
<body>

<div class="box">
        <h2><?= $row['type'] ?> Details</h2>
        <p><strong>Name:</strong> <?= $row['name'] ?></p>
        <p><strong>Email:</strong> <?= $row['email'] ?></p>
        <p><strong>Contact:</strong> <?= $row['phone'] ?></p>
        <p><strong>Status:</strong> <?= $row['status'] ?></p>
        <hr>
        <p><strong>Message:</strong></p>
        <p><?= nl2br($row['message']) ?></p>

    <br>
        <a href="dashboard.php">⬅ Back to Admin</a>
</div>

</body>
</html>
