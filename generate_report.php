<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/vendor/tecnickcom/tcpdf/tcpdf.php';
include_once './database/config.php';

if (!isset($_SESSION['user_id'])) die("Unauthorized");

$user_id = (int)$_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'student';

$selected_user = $_POST['selected_user'] ?? $user_id;
$start_date = $_POST['start_date'] ?? null;
$end_date = $_POST['end_date'] ?? null;
$scope = $_POST['scope'] ?? 'all';

if (!$start_date || !$end_date) die("Please select start and end dates.");

// ===============================
// Fetch activities from database
// ===============================
$params = [];
$types = "";
$sql = "SELECT a.id, a.category, a.duration, a.activity_date, a.notes, u.full_name 
        FROM activities a
        LEFT JOIN users u ON a.user_id = u.id
        WHERE DATE(a.activity_date) BETWEEN ? AND ?";
$params[] = $start_date;
$params[] = $end_date;
$types = "ss";

if ($role === 'student') {
    $sql .= " AND a.user_id = ?";
    $params[] = $user_id;
    $types .= "i";
} else if ($selected_user !== 'all') {
    $sql .= " AND a.user_id = ?";
    $params[] = (int)$selected_user;
    $types .= "i";
}
$sql .= " ORDER BY a.activity_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$activities = [];
while ($row = $result->fetch_assoc()) $activities[] = $row;
$stmt->close();

// ===============================
// Build HTML table
// ===============================
$html = "
<h2 style='text-align:center;'>Activity Report</h2>
<p style='text-align:center;'>Scope: <b>$scope</b> | From <b>$start_date</b> To <b>$end_date</b></p>
<table cellpadding='6' cellspacing='0' border='1' style='border-collapse:collapse; width:100%; font-family:Arial; font-size:12px;'>
    <thead style='background-color:#4CAF50; color:white;'>
        <tr>
            <th style='border:1px solid #000;'>Student</th>
            <th style='border:1px solid #000;'>Category</th>
            <th style='border:1px solid #000;'>Duration</th>
            <th style='border:1px solid #000;'>Date</th>
            <th style='border:1px solid #000;'>Notes</th>
        </tr>
    </thead>
    <tbody>
";

if (count($activities) > 0) {
    $rowColor = false;
    foreach ($activities as $act) {
        $bg = $rowColor ? "#f9f9f9" : "#ffffff";
        $html .= "<tr style='background-color:$bg;'>
                    <td style='border:1px solid #000;'>".htmlspecialchars($act['full_name'])."</td>
                    <td style='border:1px solid #000;'>".htmlspecialchars($act['category'])."</td>
                    <td style='border:1px solid #000;'>".htmlspecialchars($act['duration'])."</td>
                    <td style='border:1px solid #000;'>".htmlspecialchars($act['activity_date'])."</td>
                    <td style='border:1px solid #000;'>".htmlspecialchars($act['notes'])."</td>
                  </tr>";
        $rowColor = !$rowColor;
    }
} else {
    $html .= "<tr><td colspan='5' align='center' style='border:1px solid #000;'>No activities found.</td></tr>";
}
$html .= "</tbody></table>";

// ===============================
// Create PDF
// ===============================
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->writeHTML($html, true, false, true, false, '');
$report_dir = __DIR__ . '/reports/';
if (!file_exists($report_dir)) mkdir($report_dir, 0777, true);
$report_name = 'activity_report_' . time() . '.pdf';
$report_path = $report_dir . $report_name;
$pdf->Output($report_path, 'F');

// ===============================
// Get user email
// ===============================
$user_stmt = $conn->prepare("SELECT email, full_name FROM users WHERE id=?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_data = $user_result->fetch_assoc();
$user_stmt->close();

$user_email = $user_data['email'];
$user_name = $user_data['full_name'];

// ===============================
// Fix for undefined HTTPS
// ===============================
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https://" : "http://";
$download_link = $protocol . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reports/" . urlencode($report_name);

// ===============================
// Send email
// ===============================
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'riobiala802@gmail.com';
    $mail->Password   = 'tpfikqkvosskthio';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('riobiala802@gmail.com', 'Activity System');
    $mail->addAddress($user_email, $user_name);
    $mail->addAttachment($report_path);
    $mail->isHTML(true);
    $mail->Subject = '✅ Your Activity Report is Ready!';
    $mail->Body = "
        <h3>Hello {$user_name},</h3>
        <p>Your activity report has been successfully generated.</p>
        <p>You can download or save it here:</p>
        <a href='{$download_link}' style='padding:10px 20px; background:#28a745; color:#fff; text-decoration:none;'>Download Report</a>
        <br><br>
        <p>Thank you for using our Activity System!</p>
    ";
    $mail->send();
} catch (Exception $e) {
    // Ignore email failure
}

// ===============================
// Show HTML report and auto-print
// ===============================
echo "<!DOCTYPE html>
<html>
<head>
<title>Activity Report</title>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
<style>
/* HIDE ONLY BUTTONS & NOT TABLE ON PRINT */
@media print {
    button, .print-info {
        display: none !important;
    }
    body { background: #fff !important; }
}
</style>
<script>
window.onload = function() {
    window.print();
};
</script>
</head>
<body class='bg-light'>
<div class='container my-4'>
    <div class='card p-3 shadow-sm'>
        {$html}
        <div class='mt-3 print-info'>
            <button onclick='window.print();' class='btn btn-primary'>Print Again</button>
        </div>
        <p class='mt-2 text-success print-info'>
            The report has also been emailed to: <b>{$user_email}</b>
        </p>
    </div>
</div>
</body>
</html>";
?>