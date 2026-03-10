<?php
include __DIR__ . '/db.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $mobile = $_POST['mobile'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM patients WHERE mobile='" . $conn->real_escape_string($mobile) . "' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                if (password_verify($password, $row['password'])) {
                        session_start();
                        $_SESSION['patient_id'] = $row['id'];
                        $_SESSION['patient_name'] = $row['first_name'];
                        header("Location: patientdashboard.php");
                        exit();
                } else {
                        $msg = "Incorrect password.";
                }
        } else {
                $msg = "Patient not found.";
        }
}

$page_title = 'Patient Login';
include __DIR__ . '/header.php';
?>

<?php include __DIR__ . '/navbar.php'; ?>

<div class="container main_content">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-3">Patient Login</h4>
                    <?php if ($msg): ?><div class="alert alert-danger"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
                    <form method="POST" novalidate>
                        <div class="form-group">
                            <label>Mobile Number</label>
                            <input type="text" name="mobile" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button class="btn btn-primary btn-block" type="submit">Login</button>
                    </form>
                    <p class="mt-3 mb-0">New patient? <a href="patient_register.php">Register</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>

</body>
</html>
