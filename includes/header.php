<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">  <!-- Removed navbar-expand-lg to always collapse -->
  <div class="container-fluid">
    <a class="navbar-brand" href="../index.php">🏠 Hostel Booking</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['role'] == 'student'): ?>
                <li class="nav-item"><a class="nav-link" href="../student/dashboard.php">📊 Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="../student/browse_rooms.php">🔍 Browse Rooms</a></li>
                <li class="nav-item"><a class="nav-link" href="../student/my_bookings.php">📋 My Bookings</a></li>
            <?php elseif ($_SESSION['role'] == 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="../admin/dashboard.php">📊 Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/manage_rooms.php">🏨 Manage Rooms</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/manage_bookings.php">📝 Manage Bookings</a></li>
            <?php endif; ?>
            <li class="nav-item"><a class="nav-link text-warning" href="../logout.php">🚪 Logout (<?= htmlspecialchars($_SESSION['user_name']) ?>)</a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="../login.php">🔐 Login</a></li>
            <li class="nav-item"><a class="nav-link" href="../register.php">📝 Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">