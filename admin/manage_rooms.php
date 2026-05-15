<?php
require_once '../config/db.php';
include '../includes/auth.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit; }
include '../includes/header.php';

// Add room
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_room'])) {
    $hostel = mysqli_real_escape_string($conn, $_POST['hostel_name']);
    $room = mysqli_real_escape_string($conn, $_POST['room_number']);
    $type = mysqli_real_escape_string($conn, $_POST['room_type']);
    $price = (float)$_POST['price'];
    $capacity = (int)$_POST['capacity'];

    mysqli_query($conn, "INSERT INTO rooms (hostel_name, room_number, room_type, price, capacity)
                         VALUES ('$hostel', '$room', '$type', $price, $capacity)");
    header("Location: manage_rooms.php");
    exit;
}

// Delete room
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM rooms WHERE id = $id");
    header("Location: manage_rooms.php");
    exit;
}

// Fetch all rooms with occupancy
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

<h2>Manage Rooms</h2>

<!-- Add Room Button -->
<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addRoomModal">+ Add Room</button>

<!-- Rooms Table -->
<table class="table table-bordered table-striped">
<thead class="table-dark">
    <tr>
        <th>ID</th><th>Hostel</th><th>Room No</th><th>Type</th>
        <th>Price/Month</th><th>Capacity</th><th>Booked</th><th>Available</th>
        <th>Action</th>
    </tr>
</thead>
<tbody>
<?php while ($r = mysqli_fetch_assoc($rooms)): 
    $available = $r['capacity'] - $r['booked'];
?>
<tr>
    <td><?= $r['id'] ?></td>
    <td><?= htmlspecialchars($r['hostel_name']) ?></td>
    <td><?= htmlspecialchars($r['room_number']) ?></td>
    <td><?= $r['room_type'] ?></td>
    <td>UGX. <?= $r['price'] ?></td>
    <td><?= $r['capacity'] ?></td>
    <td><?= $r['booked'] ?></td>
    <td><?= $available > 0 ? $available : '<span class="text-danger">Full</span>' ?></td>
    <td>
        <a href="?delete=<?= $r['id'] ?>" class="btn btn-sm btn-danger"
           onclick="return confirm('Delete this room?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Add New Room</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Hostel Name</label>
            <input type="text" name="hostel_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Room Number</label>
            <input type="text" name="room_number" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Room Type</label>
            <select name="room_type" class="form-control">
              <option>Single</option><option>Double</option><option>Triple</option><option>Dormitory</option>
            </select>
          </div>
          <div class="mb-3">
            <label>Price per Sem. (UGX.)</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Capacity</label>
            <input type="number" name="capacity" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="add_room" class="btn btn-success">Save Room</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>