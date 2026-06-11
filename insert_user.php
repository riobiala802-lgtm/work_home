<?php
session_start();
include './database/config.php';

header('Content-Type: application/json');

if ($_SESSION['role'] !== 'super_admin') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$role = $_POST['role'];

if(empty($full_name) || empty($email) || empty($password)){
    echo json_encode(['status'=>'error','message'=>'All fields required']);
    exit;
}

// Check email exists
$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param("s",$email);
$check->execute();
$check->store_result();

if($check->num_rows > 0){
    echo json_encode(['status'=>'error','message'=>'Email already exists']);
    exit;
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$status = 'active';

$stmt = $conn->prepare("INSERT INTO users (full_name,email,password,role,status) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss",$full_name,$email,$hashed_password,$role,$status);

if($stmt->execute()){
    echo json_encode(['status'=>'success','message'=>'User added successfully']);
} else {
    echo json_encode(['status'=>'error','message'=>'Failed to add user']);
}

$stmt->close();
$conn->close();