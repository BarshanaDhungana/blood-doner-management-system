<?php
include __DIR__ . '/db.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $first = trim($_POST['first_name'] ?? '');
        $last = trim($_POST['last_name'] ?? '');
        $age = intval($_POST['age'] ?? 0);
        $bloodgroup = trim($_POST['bloodgroup'] ?? '');
        $disease = trim($_POST['disease'] ?? '');
        $doctor = trim($_POST['doctorname'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $mobile = trim($_POST['mobile'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // basic checks
        if ($first === '' || $last === '' || $age <= 0 || $bloodgroup === '' || $address === '' || $mobile === '' || $email === '' || $password === '') {
            $msg = "Please fill in all required fields.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $msg = "Please enter a valid email address.";
        } elseif (preg_match('/\d/', $first) || preg_match('/\d/', $last)) {
            $msg = "Names cannot contain numbers.";
        } elseif (!preg_match('/^(98|97)\d{8}$/', $mobile)) {
            $msg = "Mobile number must start with 98 or 97 and contain 10 digits.";
        } else {
            // escape and hash
            $first = $conn->real_escape_string($first);
            $last = $conn->real_escape_string($last);
            $bloodgroup = $conn->real_escape_string($bloodgroup);
            $disease = $conn->real_escape_string($disease);
            $doctor = $conn->real_escape_string($doctor);
            $address = $conn->real_escape_string($address);
            $mobile = $conn->real_escape_string($mobile);
            $email = $conn->real_escape_string($email);
            $password = password_hash($password, PASSWORD_DEFAULT);

            // upload image (optional)
            $pic = '';
            if (!empty($_FILES['profile_pic']['tmp_name'])) {
                $pic = basename($_FILES['profile_pic']['name']);
                $tmp = $_FILES['profile_pic']['tmp_name'];
                move_uploaded_file($tmp, __DIR__ . "/../uploads/" . $pic);
            }

            $sql = "INSERT INTO patients 
        (first_name,last_name,age,bloodgroup,disease,doctorname,address,mobile,email,profile_pic,password)
        VALUES (?,?,?,?,?,?,?,?,?,?,?)";
            $stmt = mysqli_prepare($conn, $sql);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssissssssss', $first, $last, $age, $bloodgroup, $disease, $doctor, $address, $mobile, $email, $pic, $password);
                if (mysqli_stmt_execute($stmt)) {
                    $msg = "Registration successful. You can now login.";
                } else {
                    $msg = "Registration failed: " . mysqli_error($conn);
                }
                mysqli_stmt_close($stmt);
            } else {
                $msg = "Server error: could not prepare statement.";
            }
        }
}

$page_title = 'Patient Register';
include __DIR__ . '/header.php';
?>


<?php include __DIR__ . '/navbar.php'; ?>

<div class="signup-hero">
  <div class="signup-card">
    <h3 class="signup-title">Patient Registration</h3>
    <?php if ($msg): ?><div class="alert alert-info"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
      <div class="form-grid">
        <input type="text" name="first_name" placeholder="First Name" class="form-control" required pattern="[A-Za-z ]+" title="Letters and spaces only">
        <input type="text" name="last_name" placeholder="Last Name" class="form-control" required pattern="[A-Za-z ]+" title="Letters and spaces only">
        <input type="number" name="age" placeholder="Age" class="form-control" required min="1">
        <select name="bloodgroup" class="form-control" required>
            <option value="">Select Blood Group</option>
            <option>O+</option><option>O-</option><option>A+</option><option>A-</option>
            <option>B+</option><option>B-</option><option>AB+</option><option>AB-</option>
        </select>
        <input type="text" name="disease" placeholder="Disease (optional)" class="form-control">
        <input type="text" name="doctorname" placeholder="Doctor Name (optional)" class="form-control">
        <textarea name="address" placeholder="Address" class="form-control full" required></textarea>
        <input type="text" name="mobile" placeholder="Mobile Number" class="form-control" required pattern="(98|97)[0-9]{8}" title="Start with 98 or 97 and 10 digits">
        <input type="email" name="email" placeholder="Email Address" class="form-control" required>
        <input type="password" name="password" placeholder="Password" class="form-control" required>
        <input type="file" name="profile_pic" class="form-control full">
      </div>
      <div class="mt-3">
        <button class="btn btn-register btn-block">Register</button>
      </div>
      <p class="mt-3 text-center">Already registered? <a href="patient_login.php">Login</a></p>
    </form>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>

</body>
</html>
