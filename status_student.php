<?php
session_start();
include './database/config.php';

// Only admin/super_admin can toggle status
$role = $_SESSION['role'] ?? '';
if ($role !== 'admin' && $role !== 'super_admin') {
    die("Access Denied");
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Get current status
    $stmt = $conn->prepare("SELECT status FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if ($row) {
        // Toggle status
        $newStatus = ($row['status'] === 'active') ? 'disabled' : 'active';

        // Update in DB
        $stmt = $conn->prepare("UPDATE users SET status=? WHERE id=?");
        $stmt->bind_param("si", $newStatus, $id);
        $stmt->execute();
        $stmt->close();

        // Redirect back with message
        header("Location: manage_students.php?msg=status&id={$id}&status={$newStatus}");
        exit;
    }
}

// If something went wrong, just go back
// ===== DELETE STUDENT =====
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Redirect back with delete message
    header("Location: manage_students.php?msg=deleted&id={$id}");
    exit;
}

// Fallback
header("Location: manage_students.php");
exit;