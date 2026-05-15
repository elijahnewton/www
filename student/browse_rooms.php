<?php
require_once '../config/db.php';
include '../includes/auth.php';
include '../includes/header.php';

// Predefined rooms (hostel_name, room_number, room_type, price, capacity)
$rooms = [
    ['hostel' => 'Alpha House', 'room' => '101', 'type' => 'Single', 'price' => 3500, 'capacity' => 1],
    ['hostel' => 'Alpha House', 'room' => '102', 'type' => 'Double', 'price' => 5000, 'capacity' => 2],
    ['hostel' => 'Beta House', 'room' => '101', 'type' => 'Single', 'price' => 4000, 'capacity' => 1],
    ['hostel' => 'Beta House', 'room' => '102', 'type' => 'Triple', 'price' => 6000, 'capacity' => 3],
    ['hostel' => 'Gamma House', 'room' => '201', 'type' => 'Dormitory', 'price' => 2000, 'capacity' => 6],
];

echo '<h2>Available Rooms</h2><div class="row">';
foreach($rooms as $room) {
    // Count approved bookings for this room
    $hostel = mysqli_real_escape_string($conn, $room['hostel']);
    $rnum = mysqli_real_escape_string($conn, $room['room']);
    $res = mysqli_query($conn, "SELECT COUNT(*) as booked FROM bookings WHERE hostel_name='$hostel' AND room_number='$rnum' AND status='Approved'");
    $booked = mysqli_fetch_assoc($res)['booked'];
    $available = $room['capacity'] - $booked;
    ?>
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?= $room['hostel'] ?> - Room <?= $room['room'] ?></h5>
                <p>Type: <?= $room['type'] ?> | Price: Rs. <?= $room['price'] ?>/month</p>
                <p>Availability: <?= $available > 0 ? "$available/$room[capacity]" : 'Full' ?></p>
                <?php if($available > 0): ?>
                    <a href="book_room.php?hostel=<?= urlencode($room['hostel']) ?>&room=<?= urlencode($room['room']) ?>&type=<?= urlencode($room['type']) ?>&price=<?= $room['price'] ?>" class="btn btn-success btn-sm">Book Now</a>
                <?php else: ?>
                    <button class="btn btn-secondary btn-sm" disabled>Full</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
}
echo '</div>';
include '../includes/footer.php';
?>