<?php
session_start();
include './database/config.php';
include_once './Layouts/navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'student';

$message = "";

/* ROLE CONTROL */
if ($role === 'student') {
    $where = "WHERE activities.user_id = $user_id";
} else {
    $where = "WHERE 1"; // show all activities
}

/* ===========================
   ADD / EDIT ACTIVITY
=========================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $activity_id = $_POST['activity_id'] ?? '';
    $category = $_POST['category'] ?? '';
    $duration = $_POST['duration'] ?? '';
    $activity_date = $_POST['activity_date'] ?? '';
    $notes = $_POST['notes'] ?? '';

    if (!empty($category) && !empty($duration) && !empty($activity_date)) {

        if ($role === 'student') {
            $insert_user_id = $user_id;
        } else {
            $insert_user_id = $user_id; // admin can add for themselves (dropdown optional)
        }

        if (!empty($activity_id)) {
            // UPDATE activity
            $stmt = $conn->prepare("UPDATE activities SET category=?, duration=?, activity_date=?, notes=? WHERE id=? AND user_id=?");
            $stmt->bind_param("sdssii", $category, $duration, $activity_date, $notes, $activity_id, $insert_user_id);
            $action = 'updated';
        } else {
            // INSERT activity
            $stmt = $conn->prepare("INSERT INTO activities (user_id, category, duration, activity_date, notes) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("isdss", $insert_user_id, $category, $duration, $activity_date, $notes);
            $action = 'added';
        }

        if ($stmt->execute()) {
            $message = 'success_'.$action;
        } else {
            $message = 'error';
        }
    } else {
        $message = 'empty';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Activities</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div style="margin-left:15%;margin-top:7%; width:84%;">
    <h3 class="mb-4">📝  Activities</h3>

    <!-- Add Activity Button -->
    <div class="mb-3">
       <?php if ($role === 'student'): ?>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#activityModal" onclick="openAddModal()">
            ➕ Add Activity
        </button>
       <?php endif; ?>
    </div>

    <!-- Activities Table -->
    <table class="table table-bordered table-striped shadow-sm bg-white">
       <thead class="table-dark">
<tr>
    <th>ID</th>
    <?php if ($role !== 'student'): ?><th>User</th><?php endif; ?>
    <th>Category</th>
    <th>Duration</th>
    <th>Date & Time</th>
    <th>Notes</th>
    <th>Actions</th>
</tr>
</thead>
       <tbody>
<?php
$result = $conn->query("
    SELECT activities.*, users.full_name 
    FROM activities
    LEFT JOIN users ON activities.user_id = users.id
    $where
    ORDER BY activity_date DESC
");

while ($row = $result->fetch_assoc()):
?>
<tr>
    <td><?= $row['id'] ?></td>
    <?php if ($role !== 'student'): ?>
        <td><strong><?= htmlspecialchars($row['full_name']) ?></strong></td>
    <?php endif; ?>
    <td><?= htmlspecialchars($row['category']) ?></td>
    <td><?= $row['duration'] ?></td>
    <td><?= $row['activity_date'] ?></td>
    <td><?= htmlspecialchars($row['notes']) ?></td>
    <td>
        <!-- Edit Button -->
        <button class="btn btn-sm btn-primary" 
            onclick="openEditModal(<?= $row['id'] ?>, '<?= addslashes($row['category']) ?>', <?= $row['duration'] ?>, '<?= $row['activity_date'] ?>', '<?= addslashes($row['notes']) ?>')">
            Edit
        </button>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
    </table>
</div>

<!-- Add / Edit Activity Modal -->
<div class="modal fade" id="activityModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" id="addActivityForm">
        <input type="hidden" name="activity_id" id="activity_id" value="">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Add New Activity</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label>Category</label>
                <select name="category" class="form-control" id="category" required>
                    <option value="">Select</option>
                    <option>Work</option>
                    <option>Study</option>
                    <option>Rest</option>
                    <option>Personal</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Duration (hours)</label>
                <input type="number" step="0.1" name="duration" id="duration" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Date & Time</label>
                <input type="datetime-local" name="activity_date" id="activity_date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Notes (optional)</label>
                <input type="text" name="notes" id="notes" class="form-control">
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-success" id="modalSubmit">Save Activity</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function openAddModal() {
    document.getElementById('modalTitle').innerText = 'Add New Activity';
    document.getElementById('modalSubmit').innerText = 'Add Activity';
    document.getElementById('activity_id').value = '';
    document.getElementById('category').value = '';
    document.getElementById('duration').value = '';
    document.getElementById('activity_date').value = '';
    document.getElementById('notes').value = '';
}

function openEditModal(id, category, duration, activity_date, notes) {
    document.getElementById('modalTitle').innerText = 'Edit Activity';
    document.getElementById('modalSubmit').innerText = 'Update Activity';
    document.getElementById('activity_id').value = id;
    document.getElementById('category').value = category;
    document.getElementById('duration').value = duration;
    document.getElementById('activity_date').value = activity_date;
    document.getElementById('notes').value = notes;
    new bootstrap.Modal(document.getElementById('activityModal')).show();
}
</script>

<!-- SweetAlert -->
<?php if(strpos($message, 'success') !== false): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: 'Activity <?= strpos($message, "updated") !== false ? "updated" : "added" ?> successfully.',
    timer: 2000,
    showConfirmButton: false
});
</script>
<?php elseif($message === 'error'): ?>
<script>
Swal.fire({icon: 'error', title: 'Error!', text: 'Failed to save activity.'});
</script>
<?php elseif($message === 'empty'): ?>
<script>
Swal.fire({icon: 'warning', title: 'Warning!', text: 'Please fill all required fields.'});
</script>
<?php endif; ?>

</body>
</html>