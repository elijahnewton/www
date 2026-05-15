<?php
require_once 'config/db.php';
if(isset($_SESSION['user_id'])) {
    if($_SESSION['role'] == 'admin') header("Location: admin/dashboard.php");
    else header("Location: student/dashboard.php");
    exit;
}
include 'includes/header.php';
?>
<div class="text-center mt-5">
  <h1>University Hostel Booking</h1>
  <p class="lead">Simple and easy room booking for students.</p>
  <a href="register.php" class="btn btn-primary btn-lg">Register</a>
  <a href="login.php" class="btn btn-outline-secondary btn-lg">Login</a>
</div>
<?php include 'includes/footer.php'; ?>