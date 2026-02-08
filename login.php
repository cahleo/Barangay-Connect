<?php
session_start();
include 'db.php'; 

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}

$USERNAME = "admin";
$PASSWORD = "admin123";
$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $USERNAME && $password === $PASSWORD) {

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username; 
        $action = "Admin logged in";
        $stmt = $conn->prepare(
            "INSERT INTO barangay_logs (action, admin_username) VALUES (?,?)"
        );
        $stmt->bind_param("ss", $action, $username);
        $stmt->execute();

        header("Location: dashboard.php");
        exit();

    } else {
        $error = "Invalid username or password!";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body { font-family: Arial; background:#f4f6f8; display:flex; justify-content:center; align-items:center; height:100vh; }
        .login-box { background:#fff; padding:40px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); width:300px; }
        input { width:100%; padding:10px; margin:10px 0; border-radius:4px; border:1px solid #ccc; }
        button { width:100%; padding:10px; background:#1abc9c; color:#fff; border:none; border-radius:4px; cursor:pointer; }
        .error { color:red; text-align:center; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>
    <?php if($error != ""): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required autofocus>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>
