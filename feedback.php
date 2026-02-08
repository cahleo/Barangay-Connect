<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';
    $type    = $_POST['type'] ?? '';

    // Convert form value to ENUM value
    if ($type === 'concern') {
        $type = 'Concern';
    } elseif ($type === 'suggestion') {
        $type = 'Suggestion';
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid feedback type'
        ]);
        exit;
    }

    if ($name && $email && $phone && $message) {

        $status = 'Pending';

        $stmt = $conn->prepare(
            "INSERT INTO feedback_v1 (name, email, phone, message, status, type)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssss",
            $name,
            $email,
            $phone,
            $message,
            $status,
            $type
        );

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Feedback submitted successfully'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Database error'
            ]);
        }

        $stmt->close();
        $conn->close();
        exit;
    }

    echo json_encode([
        'success' => false,
        'message' => 'All fields are required'
    ]);
}
