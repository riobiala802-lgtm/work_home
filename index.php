<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Fatigue & Work-Life Balance System</title>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
require './database/config.php';
session_start();

$alert = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if(empty($full_name) || empty($email) || empty($password)){
        $alert = "Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'All fields are required!',
            confirmButtonColor: '#1e3c72'
        })";
    } elseif($password !== $confirm_password){
        $alert = "Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Passwords do not match!',
            confirmButtonColor: '#1e3c72'
        })";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check);

        if(mysqli_num_rows($result) > 0){
            $alert = "Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Email already exists!',
                confirmButtonColor: '#1e3c72'
            })";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $full_name, $email, $password_hash);

            if(mysqli_stmt_execute($stmt)){
                // ✅ On success, show SweetAlert and then open login modal
                $alert = "Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Account created successfully!',
                    confirmButtonColor: '#1e3c72'
                }).then(() => {
                    // Open login modal here
                    const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                    loginModal.show();
                })";
            } else {
                $alert = "Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong!',
                    confirmButtonColor: '#1e3c72'
                })";
            }
            mysqli_stmt_close($stmt);
        }
        if(isset($_SESSION['alert'])){
    echo "<script>{$_SESSION['alert']}</script>";
    unset($_SESSION['alert']); // remove it so it won't show on reload
        }}


}
?>

<!-- Google Font: Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap 5 CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="./css/styles.css">

</head>
<body>

<!-- Sign Up Modal -->
<div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header flex-column border-0 pb-0">
        <h5 class="modal-title w-100 text-center" id="signupModalLabel">Sign Up</h5>
        <button type="button" class="btn-close position-absolute top-0 end-0 me-3 mt-3" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body pt-0">
        <form  method="post" id="signupForm">
          <!-- Full Name -->
          <div class="mb-3">
            <input type="text" name="full_name" class="form-control border-bottom-only" placeholder="Full Name" >
          </div>

          <!-- Email -->
          <div class="mb-3">
            <input type="email" name="email" class="form-control border-bottom-only" placeholder="Email Address" >
          </div>

          <!-- Password -->
<div class="mb-3 position-relative">
  <input type="password" id="password" class="form-control border-bottom-only" placeholder="Password" name="password">
  <div id="password-strength" class="mt-1"></div>
</div>

<!-- Confirm Password -->
<div class="mb-3">
  <input type="password" id="confirm-password" class="form-control border-bottom-only" placeholder="Confirm Password" name="confirm_password">
</div>

          <!-- Already have account -->
          <div class="mb-3 text-center">
            <small>Already have an account? <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal">Login</a></small>
          </div>

          <!-- Sign Up Button -->
          <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-login-modal">Sign Up</button>
          </div>
        </form>
      </div>

      <!-- Modal Footer / Bottom Bar -->
      <div class="modal-footer justify-content-center border-0 pt-3">
        <small>&copy; 2026 Fatigue & Work-Life Balance System</small>
      </div>

    </div>
  </div>
</div>


<!-- Output SweetAlert -->
    <?php if(!empty($alert)): ?>
        <script>
            <?= $alert ?>;
        </script>
    <?php endif; ?>

<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header flex-column border-0 pb-0">
        <h5 class="modal-title w-100 text-center" id="loginModalLabel">Login</h5>
        <button type="button" class="btn-close position-absolute top-0 end-0 me-3 mt-3" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body pt-0">
       <form id="loginForm">
  <!-- Email -->
  <div class="mb-3">
    <input type="email" name="email" class="form-control border-bottom-only" placeholder="Email" required>
  </div>

  <!-- Password -->
  <div class="mb-3">
    <input type="password" name="password" class="form-control border-bottom-only" placeholder="Password" required>
  </div>

  <!-- Sign Up & Forgot Password Links -->
  <div class="d-flex justify-content-between mb-3">
    <a href="#" data-bs-toggle="modal" data-bs-target="#signupModal" class="text-decoration-none">Sign Up</a>
    <a href="./forgot_password.php" class="text-decoration-none">Forgot Password?</a>
  </div>

  <!-- Login Button -->
  <div class="d-grid">
    <button type="submit" name="login" class="btn btn-primary btn-login-modal">Login</button>
  </div>
</form>

      </div>

      <!-- Modal Footer / Bottom Bar -->
      <div class="modal-footer justify-content-center border-0 pt-3">
        <small>&copy; 2026 Fatigue & Work-Life Balance System</small>
      </div>

    </div>
  </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="./image/unnamed (2).jpg" alt="System Logo" class="logo-img">
    </a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
        data-bs-target="#navbarNav" aria-controls="navbarNav"
        aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-lg-center">
        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
        <li class="nav-item"><a class="nav-link"  href="#" data-bs-toggle="modal" data-bs-target="#signupModal">Sign Up</a></li>
       <li class="nav-item">
  <a class="btn btn-login mt-2 mt-lg-0 ms-lg-3" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
    Login
  </a>
</li>
      </ul>
    </div>

  </div>
</nav>

<!-- HERO CAROUSEL -->
<section class="hero-carousel-section">
  <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">

    <!-- Indicators -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">

      <!-- Slide 1 -->
      <div class="carousel-item active">
        <img src="./image/unnamed (3).jpg" class="d-block w-100 carousel-image" alt="Slide 1">
        <div class="carousel-caption d-md-block text-start">
          <h1>Monitor Your Fatigue</h1>
          <p>Track your energy levels daily and prevent burnout.</p>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="carousel-item">
        <img src="./image/unnamed (4).jpg" class="d-block w-100 carousel-image" alt="Slide 2">
        <div class="carousel-caption d-md-block text-start">
          <h1>Balance Work and Study</h1>
          <p>Plan your schedule to manage work, school, and rest efficiently.</p>
        </div>
      </div>

      <!-- Slide 3 -->
      <div class="carousel-item">
        <img src="./image/unnamed (5).jpg" class="d-block w-100 carousel-image" alt="Slide 3">
        <div class="carousel-caption d-md-block text-start">
          <h1>Improve Productivity</h1>
          <p>Maintain a healthy routine and increase your daily performance.</p>
        </div>
      </div>

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>

  </div>
</section>

<script>
    
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="./js/script.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
