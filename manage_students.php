<?php
session_start();
include './database/config.php';
include_once './Layouts/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'] ?? 'student';

/*
|--------------------------------------------------------------------------
| ONLY admin & super_admin CAN ACCESS THIS PAGE
|--------------------------------------------------------------------------
*/

if ($role !== 'admin' && $role !== 'super_admin') {
    die("Access Denied");
}

/*
|--------------------------------------------------------------------------
| FETCH ONLY STUDENTS
|--------------------------------------------------------------------------
*/

$result = $conn->query("SELECT status,id, full_name, email, role 
                        FROM users 
                        WHERE role = 'student'
                        ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    @media (max-width: 768px) {
    div[style*="margin-left:15%"] {
        margin-left: 5% !important;
        width: 90% !important;
        margin-top: 20% !important;
    }
}
</style>
<body class="bg-light">
<div style="margin-left:15%; margin-top:7%; width:84%;">

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php 
            if ($_GET['msg'] === 'status') {
                $statusText = ($_GET['status'] === 'active') ? 'disabled' : 'enabled';
                echo "Student has been {$statusText} successfully!";
            }
            if ($_GET['msg'] === 'deleted') {
                echo "Student has been deleted successfully!";
            }
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
    <h3 class="mb-4">🎓 Manage Students</h3>

    <!-- Responsive Table Wrapper -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped shadow-sm bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
            s            <td><?= htmlspecialchars($row['full_name']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
<td>
<?php
$btnText = ($row['status'] === 'active') ? 'Enable' : 'Disable';
$btnClass = ($row['status'] === 'active') ? 'btn-success' : 'btn-warning';
$confirmMsg = ($row['status'] === 'active') ? 
    'Are you sure you want to disable this student?' : 
    'Are you sure you want to enable this student?';
?>

<a href="status_student.php?id=<?= $row['id']; ?>" 
   class="btn <?= $btnClass ?> btn-sm"
   onclick="return confirm('<?= $confirmMsg ?>')">
   <?= $btnText ?>
</a>
    <a href="./status_student.php?delete=<?= $row['id']; ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Are you sure you want to delete this student?')">
       Delete
    </a>
</td>                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>