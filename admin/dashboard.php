<?php
require_once '../config/db.php';
include '../includes/auth.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit; }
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

<h4 class="mt-4">Room Occupancy</h4>
<table class="table table-bordered table-striped">
<thead class="table-dark">
    <tr><th>Hostel</th><th>Room</th><th>Capacity</th><th>Booked</th><th>Available</th></tr>
</thead>
<tbody>
<?php
$rooms = mysqli_query($conn, "
    SELECT r.*,
           COALESCE(b.booked, 0) AS booked
    FROM rooms r
    LEFT JOIN (
        SELECT hostel_name, room_number, COUNT(*) AS booked
        FROM bookings
        WHERE status = 'Approved'
        GROUP BY hostel_name, room_number
    ) b ON r.hostel_name = b.hostel_name AND r.room_number = b.room_number
    ORDER BY r.hostel_name, r.room_number
");
while ($r = mysqli_fetch_assoc($rooms)) {
    $available = $r['capacity'] - $r['booked'];
    echo "<tr>
            <td>{$r['hostel_name']}</td>
            <td>{$r['room_number']}</td>
            <td>{$r['capacity']}</td>
            <td>{$r['booked']}</td>
            <td>".($available > 0 ? $available : '<span class="text-danger">Full</span>')."</td>
          </tr>";
}
?>
</tbody>
</table>

<?php include '../includes/footer.php'; ?>