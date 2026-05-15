<?php
require_once '../config/db.php';
include '../includes/auth.php';
include '../includes/header.php';

$hostel = $_GET['hostel'] ?? '';
$room = $_GET['room'] ?? '';
$type = $_GET['type'] ?? '';
$price = $_GET['price'] ?? 0;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $checkin = $_POST['checkin_date'];
    $user_id = $_SESSION['user_id'];
    $booking_date = date('Y-m-d');
    $hostel = mysqli_real_escape_string($conn, $_POST['hostel']);
    $room = mysqli_real_escape_string($conn, $_POST['room']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $price = (float)$_POST['price'];

    $sql = "INSERT INTO bookings (user_id, hostel_name, room_number, room_type, price, checkin_date, booking_date, status)
            VALUES ($user_id, '$hostel', '$room', '$type', $price, '$checkin', '$booking_date', 'Pending')";
    if(mysqli_query($conn, $sql)) {
        echo "<div class='alert alert-success'>Booking requested! Wait for admin approval.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>
<h3>Book Room: <?= htmlspecialchars($hostel) ?> - <?= htmlspecialchars($room) ?></h3>
<form method="post">
  <input type="hidden" name="hostel" value="<?= htmlspecialchars($hostel) ?>">
  <input type="hidden" name="room" value="<?= htmlspecialchars($room) ?>">
  <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">
  <input type="hidden" name="price" value="<?= $price ?>">
  <div class="mb-3">
    <label>Type: <?= htmlspecialchars($type) ?> | Price: Rs. <?= $price ?>/month</label>
  </div>
  <div class="mb-3">
    <label>Check-in Date</label>
    <input type="date" name="checkin_date" class="form-control" min="<?= date('Y-m-d') ?>" required>
  </div>
  <button type="submit" class="btn btn-primary">Submit Booking Request</button>
  <a href="browse_rooms.php" class="btn btn-secondary">Cancel</a>
</form>
<?php include '../includes/footer.php'; ?>