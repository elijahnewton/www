<?php
require_once '../config/db.php';
include '../includes/auth.php';
include '../includes/header.php';
$user_id = $_SESSION['user_id'];
$bookings = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM bookings WHERE user_id=$user_id");
$total = mysqli_fetch_assoc($bookings)['cnt'];
?>
<h2>Welcome, <?= $_SESSION['user_name'] ?></h2>
<div class="row mt-4">
  <div class="col-md-4">
    <div class="card text-center"><div class="card-body"><h5>My Bookings</h5><p class="display-6"><?= $total ?></p><a href="my_bookings.php" class="btn btn-primary btn-sm">View</a></div></div>
  </div>
  <div class="col-md-4">
    <div class="card text-center"><div class="card-body"><h5>Browse Rooms</h5><a href="browse_rooms.php" class="btn btn-success btn-sm">Book Now</a></div></div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>