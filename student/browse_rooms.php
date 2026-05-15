<?php
require_once '../config/db.php';
include '../includes/auth.php';
include '../includes/header.php';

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
?>

<h2>Available Rooms</h2>
<div class="row">
<?php while ($room = mysqli_fetch_assoc($rooms)): 
    $available = $room['capacity'] - $room['booked'];
?>
  <div class="col-md-4 mb-4">
    <div class="card h-100 shadow-sm">
      <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($room['hostel_name']) ?> - Room <?= htmlspecialchars($room['room_number']) ?></h5>
        <p class="card-text">
          Type: <?= $room['room_type'] ?><br>
          Price: UGX. <?= $room['price'] ?>/Sem.<br>
          Availability: <strong><?= $available > 0 ? "$available / {$room['capacity']}" : '<span class="text-danger">Full</span>' ?></strong>
        </p>
        <?php if ($available > 0): ?>
          <a href="book_room.php?room_id=<?= $room['id'] ?>" class="btn btn-success">Book Now</a>
        <?php else: ?>
          <button class="btn btn-secondary" disabled>Full</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endwhile; ?>
</div>

<?php include '../includes/footer.php'; ?>