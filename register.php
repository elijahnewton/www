<?php
require_once 'config/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $gender = $_POST['gender'];
    $reg = mysqli_real_escape_string($conn, $_POST['registration_number']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $year = (int)$_POST['year'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (full_name, email, phone, gender, registration_number, course, year_of_study, password, role)
            VALUES ('$name', '$email', '$phone', '$gender', '$reg', '$course', $year, '$pass', 'student')";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['role'] = 'student';
        $_SESSION['user_name'] = $name;
        header("Location: student/dashboard.php");
        exit;
    } else {
        $error = "Registration failed. Email or Reg No might already exist.";
    }
}
include 'includes/header.php';
?>
<h2>Student Registration</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="post">
  <div class="row">
    <div class="col-md-6 mb-3"><label>Full Name</label><input type="text" name="full_name" class="form-control" required></div>
    <div class="col-md-6 mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
    <div class="col-md-6 mb-3"><label>Gender</label><select name="gender" class="form-control"><option>Male</option><option>Female</option><option>Other</option></select></div>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3"><label>Registration Number</label><input type="text" name="registration_number" class="form-control" required></div>
    <div class="col-md-6 mb-3"><label>Course</label><input type="text" name="course" class="form-control"></div>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3"><label>Year of Study</label><input type="number" name="year" class="form-control" min="1" max="5" required></div>
    <div class="col-md-6 mb-3">
      <label>Password</label>
      <input type="password" name="password" id="regPassword" class="form-control" required>
    </div>
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="showRegPassword" onclick="togglePassword('regPassword')">
    <label class="form-check-label" for="showRegPassword">Show Password</label>
  </div>
  <button type="submit" class="btn btn-success">Register</button>
  <p class="mt-2">Already registered? <a href="login.php">Login</a></p>
</form>

<script>
function togglePassword(fieldId) {
    var field = document.getElementById(fieldId);
    field.type = (field.type === 'password') ? 'text' : 'password';
}
</script>

<?php include 'includes/footer.php'; ?>