<?php
require_once 'config/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['user_name'] = $row['full_name'];
            if ($row['role'] == 'admin') header("Location: admin/dashboard.php");
            else header("Location: student/dashboard.php");
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No user found with that email.";
    }
}
include 'includes/header.php';
?>
<h2>Login</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Password</label>
    <input type="password" name="password" id="loginPassword" class="form-control" required>
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="showLoginPassword" onclick="togglePassword('loginPassword')">
    <label class="form-check-label" for="showLoginPassword">Show Password</label>
  </div>
  <button type="submit" class="btn btn-primary">Login</button>
  <p class="mt-2">Don't have an account? <a href="register.php">Register</a></p>
</form>

<script>
function togglePassword(fieldId) {
    var field = document.getElementById(fieldId);
    field.type = (field.type === 'password') ? 'text' : 'password';
}
</script>

<?php include 'includes/footer.php'; ?>