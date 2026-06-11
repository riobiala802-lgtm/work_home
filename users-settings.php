<?php
session_start();
include './database/config.php'; // Your database connection
include_once './Layouts/navbar.php';

// 1️⃣ AUTHENTICATION CHECK
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$message = "";

// 2️⃣ FETCH CURRENT SETTINGS
$stmt = $conn->prepare("SELECT * FROM user_settings WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$settings = $result->fetch_assoc();

// Default values if no settings exist
$weekly_goals = $settings['weekly_goals'] ?? '';
$notification_frequency = $settings['notification_frequency'] ?? 'weekly';

// 3️⃣ HANDLE FORM SUBMISSION
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $weekly_goals = $_POST['weekly_goals'] ?? '';
    $notification_frequency = $_POST['notification_frequency'] ?? 'weekly';

    if ($settings) {
        // Update existing settings
        $stmt = $conn->prepare("UPDATE user_settings SET weekly_goals=?, notification_frequency=? WHERE user_id=?");
        $stmt->bind_param("ssi", $weekly_goals, $notification_frequency, $user_id);
    } else {
        // Insert new settings
        $stmt = $conn->prepare("INSERT INTO user_settings (user_id, weekly_goals, notification_frequency) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $weekly_goals, $notification_frequency);
    }

    if ($stmt->execute()) {
        $message = "success";
    } else {
        $message = "error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>System Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container " style="margin-top: 5%;">
    <h2>System Settings</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Weekly Goals (per category, comma-separated)</label>
            <input type="text" name="weekly_goals" class="form-control" value="<?= htmlspecialchars($weekly_goals) ?>" placeholder="e.g., Work:5, Study:3, Rest:2">
        </div>

        <div class="mb-3">
            <label>Notification Frequency</label>
            <select name="notification_frequency" class="form-control">
                <option value="daily" <?= $notification_frequency=='daily'?'selected':'' ?>>Daily</option>
                <option value="weekly" <?= $notification_frequency=='weekly'?'selected':'' ?>>Weekly</option>
                <option value="monthly" <?= $notification_frequency=='monthly'?'selected':'' ?>>Monthly</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Save Settings</button>
    </form>
</div>

<!-- SweetAlert Notifications -->
<?php if($message === 'success'): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Settings Saved!',
    text: 'Your goals and preferences have been updated.',
    timer: 2000,
    showConfirmButton: false
});
</script>
<?php elseif($message === 'error'): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Error!',
    text: 'Failed to save settings. Try again.'
});
</script>
<?php endif; ?>

</body>
</html>