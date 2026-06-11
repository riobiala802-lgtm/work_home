<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // redirect to login if not logged in
    exit;
}
include './database/config.php';
$username = $_SESSION['role'] ?? 'User';




?>



<!DOCTYPE html>
<html>
<head>
    <title>Activity Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    overflow-x: hidden;
}

/* ===== SIDEBAR ===== */
#sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: linear-gradient(180deg, #1e3c72, #c31432);
    box-shadow: 4px 0 18px rgba(0, 0, 0, 0.35);
    padding-top: 80px;
    color: white;
    transition: 0.3s ease;
    z-index: 1000;
}

#sidebar h4 {
    position: absolute;
    top: 20px;
    width: 100%;
}

#sidebar a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 12px 20px;
    transition: 0.3s;
}

#sidebar a:hover {
    background: rgba(255,255,255,0.2);
    padding-left: 25px;
}

/* ===== NAVBAR ===== */
.navbar-custom {
    margin-left: 250px;
    background: rgba(30, 60, 114, 0.9);
    backdrop-filter: blur(5px);
}

/* ===== CONTENT ===== */
#content {
    margin-left: 250px;
    padding: 100px 30px 30px 30px;
}

/* ===== MOBILE RESPONSIVE ===== */
@media (max-width: 768px) {

    #sidebar {
        left: -250px;
    }

    #sidebar.active {
        left: 0;
    }

    .navbar-custom {
        margin-left: 0;
    }

    #content {
        margin-left: 0;
        padding: 100px 15px 30px 15px;
    }

    #overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.4);
        z-index: 999;
    }

    #overlay.active {
        display: block;
    }
}
</style>
</head>

<body class="bg-light">
<!-- OVERLAY (for mobile) -->
<div id="overlay" onclick="toggleSidebar()"></div><!-- SIDEBAR -->
<div id="sidebar" class="sidebar">
    <h4 class="sidebar-title text-center">Fatigue System</h4>

<?php
$role = $_SESSION['role'] ?? '';
?>

<a href="../dashboard.php"><span class="icon">🏠</span> Dashboard</a>

<?php if($role === 'student'): ?>

    <a href="../manage_activity.php"><span class="icon">➕</span> View Activity</a>
    <a href="../report.php"><span class="icon">📄</span> My Report</a>

<?php elseif($role === 'admin'): ?>

    <a href="../manage_activity.php"><span class="icon">📊</span> Manage Activities</a>
    <a href="../report.php"><span class="icon">📄</span> Student Reports</a>
    <a href="../manage_students.php"><span class="icon">👨‍🎓</span> Manage Students</a>

<?php elseif($role === 'super_admin'): ?>

    <a href="../manage_activity.php"><span class="icon">📊</span> Manage Activities</a>
    <a href="../report.php"><span class="icon">📄</span> System Reports</a>
    <a href="../manage_students.php"><span class="icon">👨‍🎓</span> Manage Students</a>
    <a href="../manage-admin.php"><span class="icon">👨‍💼</span> Manage Admins</a>
    <a href="../users-settings.php"><span class="icon">⚙</span> System Settings</a>

<?php endif; ?>

<!-- USER DROPDOWN (ONLY ONE TIME) -->
<div class="mt-4 px-3 d-md-none">
  <div class="dropdown">
    <a class="nav-link dropdown-toggle text-white" href="#" role="button"
       data-bs-toggle="dropdown">
       👤 <?php echo htmlspecialchars($username); ?>
    </a>

    <ul class="dropdown-menu">
      <li>
        <a class="dropdown-item text-danger" href="logout.php">Logout</a>
      </li>
    </ul>
  </div>
</div>

</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
  <div class="container-fluid">

    <!-- Mobile Toggle Button -->
    <button class="btn btn-light d-md-none me-2" onclick="toggleSidebar()">☰</button>

    <a class="navbar-brand fw-bold" href="#">
        <img src="./image/unnamed (2).jpg" width="30" class="me-2">
    </a>

    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" href="#" role="button"
             data-bs-toggle="dropdown">
             👤 <?php echo htmlspecialchars($username); ?>
          </a>

          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item text-danger" href="logout.php">Logout</a>
            </li>
          </ul>
        </li>
      </ul>
    </div>

  </div>
</nav>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("active");
    document.getElementById("overlay").classList.toggle("active");
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
