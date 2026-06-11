<?php
include './database/config.php';

// Read JSON
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$id = (int)$data['id'];
$category = $data['category'];
$duration = $data['duration'];
$activity_date = $data['activity_date'];
$notes = $data['notes'];

// Update query
$stmt = $conn->prepare("UPDATE activities SET category=?, duration=?, activity_date=?, notes=? WHERE id=?");
$stmt->bind_param("ssssi", $category, $duration, $activity_date, $notes, $id);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'category' => $category,
        'duration' => $duration,
        'activity_date' => $activity_date,
        'notes' => $notes
    ]);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}
$stmt->close();
$conn->close();
?>