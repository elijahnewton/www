<?php
require_once '../config/db.php';
include '../includes/auth.php';
include '../includes/header.php';
$user_id = $_SESSION['user_id'];

// Cancel if requested
if (isset($_GET['cancel'])) {
    $bid = (int)$_GET['cancel'];
    mysqli_query($conn, "UPDATE bookings SET status='Cancelled' WHERE id=$bid AND user_id=$user_id AND status='Pending'");
    header("Location: my_bookings.php"); exit;
}

$bookings = mysqli_query($conn, "
    SELECT b.*, r.hostel_name, r.room_number, r.room_type, r.price
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    WHERE b.user_id = $user_id
    ORDER BY b.created_at DESC
");
?>
<h2>My Bookings</h2>
<table class="table table-striped">
<thead><tr><th>Hostel</th><th>Room</th><th>Type</th><th>Check-in</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<?php while ($b = mysqli_fetch_assoc($bookings)): ?>
<tr>
    <td><?= htmlspecialchars($b['hostel_name']) ?></td>
    <td><?= htmlspecialchars($b['room_number']) ?></td>
    <td><?= $b['room_type'] ?></td>
    <td><?= $b['checkin_date'] ?></td>
    <td><span class="badge bg-<?= $b['status']=='Approved'?'success':($b['status']=='Pending'?'warning':'danger') ?>"><?= $b['status'] ?></span></td>
    <td>
        <?php if ($b['status'] == 'Pending'): ?>
            <a href="?cancel=<?= $b['id'] ?>" class="btn btn-sm btn-danger">Cancel</a>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php include '../includes/footer.php'; ?>