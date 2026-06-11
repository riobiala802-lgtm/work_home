<?php
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
require_once '../database/config.php';
$email = $data['email'] ?? '';

$exists = false;

if($email){

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    $conn->close();
}

echo json_encode(['exists' => $exists]);
?>
