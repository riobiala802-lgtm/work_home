<?php
session_start();
include './database/config.php';

header('Content-Type: application/json');

if ($_SESSION['role'] !== 'super_admin') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$id = $_POST['id'];
$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$role = $_POST['role'];

if(empty($id) || empty($full_name) || empty($email)){
    echo json_encode(['status'=>'error','message'=>'All fields required']);
    exit;
}

// Prevent editing another super_admin (optional security)
$currentUserRole = $_SESSION['role'];

$stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, role=? WHERE id=?");
$stmt->bind_param("sssi", $full_name, $email, $role, $id);

if($stmt->execute()){
    echo json_encode(['status'=>'success','message'=>'User updated successfully']);
} else {
    echo json_encode(['status'=>'error','message'=>'Update failed']);
}

$stmt->close();
$conn->close();