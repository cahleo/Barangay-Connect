<?php
$conn = new mysqli("localhost", "root", "", "feedback_barangay");
if ($conn->connect_error) {
    die("Connection failed");
}
?>
