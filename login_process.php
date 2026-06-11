<?php
require './database/config.php';
session_start();

header('Content-Type: application/json');

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$response = [];

if(empty($email) || empty($password)){
    $response = [
        'status' => 'error',
        'message' => 'Email and password are required!'
    ];
} else {
    // Prepare statement
    $stmt = $conn->prepare("SELECT id, password, role, status FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows === 0){
        $response = [
            'status' => 'error',
            'message' => 'Email not registered!'
        ];
    } else {
        $stmt->bind_result($user_id, $hashed_password, $role, $status);
        $stmt->fetch();

        // Check if account is disabled
        if($status === 'disabled'){
            $response = [
                'status' => 'error',
                'message' => 'Your account is disabled. Please contact the administrator.'
            ];
        }
        elseif(!password_verify($password, $hashed_password)){
            $response = [
                'status' => 'error',
                'message' => 'Incorrect password!'
            ];
        } else {
            // Set session variables
            $_SESSION['user_email'] = $email;
            $_SESSION['user_id'] = $user_id;
            $_SESSION['role'] = $role; // student, admin, super-admin, etc.

            $response = [
                'status' => 'success',
                'message' => 'Login successful!',
                'role' => $role
            ];
        }
    }
    $stmt->close();
}

$conn->close();
echo json_encode($response);
exit;