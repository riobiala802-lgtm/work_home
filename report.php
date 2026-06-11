<?php
session_start();
include './database/config.php';
include_once './Layouts/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'student';

/*
|--------------------------------------------------------------------------
| Only logged users allowed
|--------------------------------------------------------------------------
*/
?>

<!DOCTYPE html>
<html>
<head>
    <title>Activity Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div style="margin-left:15%;margin-top:7%; width:84%;">
    <h3 class="mb-4">
        📄 
        <?php
        if ($role === 'student') {
            echo "Student Report";
        } elseif ($role === 'admin') {
            echo "Admin Report";
        } else {
            echo "Super Admin Report";
        }
        ?>
    </h3>

    <div class="card p-3 shadow-sm">
        <form method="POST" action="generate_report.php" target="_blank">

            <div class="row g-3">

                <!-- Admin & Super Admin Can Select Student -->
                <?php if ($role !== 'student'): ?>
                <div class="col-md-4">
                    <label>Select Student</label>
                    <select name="selected_user" class="form-control">
                        <option value="all">All Students</option>

                        <?php
                        $students = $conn->query("SELECT id, full_name FROM users WHERE role = 'student'");
                        while ($stu = $students->fetch_assoc()):
                        ?>
                            <option value="<?= $stu['id']; ?>">
                                <?= htmlspecialchars($stu['full_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <?php endif; ?>

                <div class="col-md-4">
                    <label>Report Scope</label>
                    <select name="scope" class="form-control" required>
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly">Monthly</option>
                        <option value="all">All Time</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Report Format</label>
                    <select name="format" class="form-control" required>
                        <option value="pdf">PDF</option>
                    </select>
                </div>

            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Generate Report</button>
            </div>

        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>