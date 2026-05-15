<?php
require_once '../config/db.php';
include '../includes/auth.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit; }
include '../includes/header.php';

// Approve/Reject
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_GET['action'] == 'approve') {
        mysqli_query($conn, "UPDATE bookings SET status='Approved' WHERE id=$id AND status='Pending'");
    } elseif ($_GET['action'] == 'reject') {
        mysqli_query($conn, "UPDATE bookings SET status='Rejected' WHERE id=$id AND status='Pending'");
    }
    header("Location: manage_bookings.php"); exit;
}

$bookings = mysqli_query($conn, "
    SELECT b.*, u.full_name, u.email,
           r.hostel_name, r.room_number, r.room_type
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN rooms r ON b.room_id = r.id
    ORDER BY b.created_at DESC
");
?>
<h2>All Bookings</h2>
<table class="table table-bordered">
<thead><tr><th>ID</th><th>Student</th><th>Email</th><th>Hostel</th><th>Room</th><th>Type</th><th>Check-in</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<?php while ($b = mysqli_fetch_assoc($bookings)): ?>
<tr>
    <td><?= $b['id'] ?></td>
    <td><?= htmlspecialchars($b['full_name']) ?></td>
    <td><?= htmlspecialchars($b['email']) ?></td>
    <td><?= htmlspecialchars($b['hostel_name']) ?></td>
    <td><?= htmlspecialchars($b['room_number']) ?></td>
    <td><?= $b['room_type'] ?></td>
    <td><?= $b['checkin_date'] ?></td>
    <td><?= $b['status'] ?></td>
    <td>
        <?php if ($b['status'] == 'Pending'): ?>
            <a href="?action=approve&id=<?= $b['id'] ?>" class="btn btn-sm btn-success">Approve</a>
            <a href="?action=reject&id=<?= $b['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php include '../includes/footer.php'; ?>