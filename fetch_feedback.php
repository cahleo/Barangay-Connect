<?php
include 'db.php';

$type = $_GET['type'] === 'concern' ? 'Concern' : 'Suggestion';

$stmt = $conn->prepare(
  "SELECT id, name, email, phone, message, status 
   FROM feedback_v1 
   WHERE type=? 
   ORDER BY id DESC"
);
$stmt->bind_param("s", $type);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while($row = $result->fetch_assoc()){
  $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);

$stmt->close();
$conn->close();
