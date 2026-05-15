<?php
require_once '../config/db.php';
include '../includes/auth.php';
if($_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit; }
include '../includes/header.php';

$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM users WHERE role='student'"))['cnt'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM bookings WHERE status='Pending'"))['cnt'];
$approved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM bookings WHERE status='Approved'"))['cnt'];
?>
<h2>Admin Dashboard</h2>
<div class="row mt-4">
  <div class="col-md-4"><div class="card text-white bg-primary mb-3"><div class="card-body"><h5>Total Students</h5><p class="display-6"><?= $total_students ?></p></div></div></div>
  <div class="col-md-4"><div class="card text-white bg-warning mb-3"><div class="card-body"><h5>Pending Bookings</h5><p class="display-6"><?= $pending ?></p></div></div></div>
  <div class="col-md-4"><div class="card text-white bg-success mb-3"><div class="card-body"><h5>Approved Bookings</h5><p class="display-6"><?= $approved ?></p></div></div></div>
</div>

<h4 class="mt-4">Occupancy Overview</h4>
<table class="table table-bordered">
<thead><tr><th>Hostel</th><th>Room</th><th>Capacity</th><th>Booked (Approved)</th><th>Available</th></tr></thead>
<tbody>
<?php
// Hardcoded room list for occupancy (same as browse_rooms)
$rooms = [
    ['hostel' => 'Alpha House', 'room' => '101', 'capacity' => 1],
    ['hostel' => 'Alpha House', 'room' => '102', 'capacity' => 2],
    ['hostel' => 'Beta House', 'room' => '101', 'capacity' => 1],
    ['hostel' => 'Beta House', 'room' => '102', 'capacity' => 3],
    ['hostel' => 'Gamma House', 'room' => '201', 'capacity' => 6],
];
foreach($rooms as $r) {
    $hostel = mysqli_real_escape_string($conn, $r['hostel']);
    $room = mysqli_real_escape_string($conn, $r['room']);
    $res = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM bookings WHERE hostel_name='$hostel' AND room_number='$room' AND status='Approved'");
    $booked = mysqli_fetch_assoc($res)['cnt'];
    $avail = $r['capacity'] - $booked;
    echo "<tr><td>{$r['hostel']}</td><td>{$r['room']}</td><td>{$r['capacity']}</td><td>$booked</td><td>$avail</td></tr>";
}
?>
</tbody>
</table>
<?php include '../includes/footer.php'; ?>