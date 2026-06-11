<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require './database/config.php';

// Include PHPMailer (install via Composer or manually)
require './vendor/autoload.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';

    // Check if user exists
    $stmt = $conn->prepare("SELECT id, full_name FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // Generate OTP
        $otp = rand(100000, 999999);

        // Save OTP in session instead of DB
        $_SESSION['reset_user_id'] = $user['id'];
        $_SESSION['otp_code'] = $otp;
        $_SESSION['otp_expires'] = time() + 600; // expires in 10 minutes

        // Send OTP via email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username   = 'riobiala802@gmail.com';
            $mail->Password   = 'tpfikqkvosskthio';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('riobiala802@gmail.com', 'Your App');
            $mail->addAddress($email, $user['full_name']);

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset OTP';
            $mail->Body = "Your OTP for password reset is: <b>$otp</b>. It expires in 10 minutes.";

            $mail->send();

            header("Location: reset_password.php");
            exit();
        } catch (Exception $e) {
            $message = "Failed to send OTP. Mailer Error: {$mail->ErrorInfo}";
        }

    } else {
        $message = "No user found with that email.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 500px;">
    <h3>Forgot Password</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Send OTP</button>
    </form>
    <?php if($message): ?>
        <div class="alert alert-warning mt-2"><?= htmlspecialchars($message) ?></div>
<?php  endif?>
</div>

</body>
</html>