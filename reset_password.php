<?php
session_start();
include './database/config.php'; // DB connection only for updating password

$message = '';

if (!isset($_SESSION['reset_user_id']) || !isset($_SESSION['otp_code'])) {
    header("Location: forgot_password.php");
    exit();
}

$user_id = $_SESSION['reset_user_id'];
$session_otp = $_SESSION['otp_code'];
$otp_expires = $_SESSION['otp_expires'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = $_POST['otp'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } elseif ($otp != $session_otp || time() > $otp_expires) {
        $message = "Invalid or expired OTP.";
    } else {
        // OTP is valid → update password
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $hashed, $user_id);
        if ($stmt->execute()) {
            // Clear session OTP
            unset($_SESSION['reset_user_id'], $_SESSION['otp_code'], $_SESSION['otp_expires']);
            $message = "success";
        } else {
            $message = "Failed to update password. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 500px;">
    <h3>Reset Password</h3>
    <form method="POST">
        <div class="mb-3">
            <label>OTP</label>
            <input type="text" name="otp" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Reset Password</button>
    </form>
</div>

<?php if($message === 'success'): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Password Reset!',
    text: 'Your password has been updated successfully.',
    timer: 2000,
    showConfirmButton: false
}).then(()=>{ window.location='./index.php'; });
</script>
<?php elseif($message): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '<?= htmlspecialchars($message) ?>'
});
</script>
<?php endif; ?>

</body>
</html>