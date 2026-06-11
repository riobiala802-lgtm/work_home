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

if ( $role !== 'super_admin') {
    die("Access Denied");
}

/*
|--------------------------------------------------------------------------
| FETCH ONLY STUDENTS
|--------------------------------------------------- -----------------------
*/

$result = $conn->query("SELECT status,id, full_name, email, role 
                        FROM users 
                        WHERE role  in ('admin','super_admin')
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


<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addUserForm">
        <div class="modal-header">
          <h5 class="modal-title">Add New User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" required>
              <option value="admin">Admin</option>
              <option value="super_admin">Super Admin</option>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save User</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editUserForm">
        <div class="modal-header">
          <h5 class="modal-title">Edit User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="id" id="edit_id">

          <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="full_name" id="edit_name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" id="edit_email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Role</label>
            <select name="role" id="edit_role" class="form-control" required>
              <option value="admin">Admin</option>
              <option value="super_admin">Super Admin</option>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update User</button>
        </div>
      </form>
    </div>
  </div>
</div>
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
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>🎓 Manage Users</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
        + Add User
    </button>
</div>

    <!-- Responsive Table Wrapper -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped shadow-sm bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Position</th>

                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= htmlspecialchars($row['full_name']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['role']); ?></td>

<td>
<?php
$btnText = ($row['status'] === 'active') ? 'Enable' : 'Disable';
$btnClass = ($row['status'] === 'active') ? 'btn-success' : 'btn-warning';
$confirmMsg = ($row['status'] === 'active') ? 
    'Are you sure you want to disable this users?' : 
    'Are you sure you want to enable this  users?';
?>

<a href="./admin-disabled.php?id=<?= $row['id']; ?>" 
   class="btn <?= $btnClass ?> btn-sm"
   onclick="return confirm('<?= $confirmMsg ?>')">
   <?= $btnText ?>
</a>
<a href="#" 
   class="btn btn-info btn-sm editBtn"
   data-id="<?= $row['id']; ?>"
   data-name="<?= htmlspecialchars($row['full_name']); ?>"
   data-email="<?= htmlspecialchars($row['email']); ?>"
   data-role="<?= $row['role']; ?>">
   Edit
</a>
    <a href="./admin-disabled.php?delete=<?= $row['id']; ?>" 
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById("addUserForm").addEventListener("submit", function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch("insert_user.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === "success"){
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire("Error", data.message, "error");
        }
    });
});
</script>


<script>
const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));

// Open modal & fill data
document.querySelectorAll('.editBtn').forEach(button => {
    button.addEventListener('click', function () {
        document.getElementById('edit_id').value = this.dataset.id;
        document.getElementById('edit_name').value = this.dataset.name;
        document.getElementById('edit_email').value = this.dataset.email;
        document.getElementById('edit_role').value = this.dataset.role;

        editModal.show();
    });
});

// Submit edit form
document.getElementById("editUserForm").addEventListener("submit", function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch("update_user.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === "success"){
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire("Error", data.message, "error");
        }
    });
});
</script>
</html>