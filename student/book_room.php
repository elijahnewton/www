<?php
require_once '../config/db.php';
include '../includes/auth.php';
include '../includes/header.php';

// Fetch room details
$room_id = (int)$_GET['room_id'];
$room = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM rooms WHERE id = $room_id"));
if (!$room) {
    echo "<div class='alert alert-danger'>Room not found.</div>";
    include '../includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $checkin = $_POST['checkin_date'];
    $user_id = $_SESSION['user_id'];
    $booking_date = date('Y-m-d');

    $hostel = mysqli_real_escape_string($conn, $room['hostel_name']);
    $room_no = mysqli_real_escape_string($conn, $room['room_number']);
    $type = mysqli_real_escape_string($conn, $room['room_type']);
    $price = $room['price'];

    $sql = "INSERT INTO bookings (user_id, hostel_name, room_number, room_type, price, checkin_date, booking_date, status)
            VALUES ($user_id, '$hostel', '$room_no', '$type', $price, '$checkin', '$booking_date', 'Pending')";
    if (mysqli_query($conn, $sql)) {
        echo "<div class='alert alert-success'>Booking request submitted! Waiting for admin approval.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<h3>Book Room</h3>
<div class="card mb-4">
  <div class="card-body">
    <h5><?= htmlspecialchars($room['hostel_name']) ?> – Room <?= htmlspecialchars($room['room_number']) ?></h5>
    <p>Type: <?= $room['room_type'] ?> | Price: UGX. <?= $room['price'] ?>/month</p>
  </div>
</div>

<form method="post">
  <div class="mb-3">
    <label>Check-in Date</label>
    <input type="date" name="checkin_date" class="form-control" min="<?= date('Y-m-d') ?>" required>
  </div>
  <button type="submit" class="btn btn-primary">Submit Booking Request</button>
  <a href="browse_rooms.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include '../includes/footer.php'; ?>