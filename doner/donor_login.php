<?php
include "../patient/db.php";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM donors WHERE mobile='$mobile'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $donor = mysqli_fetch_assoc($result);
        // compare plain-text password
        if ($password === ($donor['password'] ?? '')) {
            if (session_status() == PHP_SESSION_NONE) session_start();
            $_SESSION['donor_id'] = $donor['id'];
            header("Location: donor_dashboard.php");
            exit;
        } else {
            $error = "Incorrect mobile number or password";
        }
    } else {
        $error = "Incorrect mobile number or password";
    }
}

$page_title = 'Donor Login';
include "../patient/header.php";
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow">
                <div class="card-header bg-danger text-white text-center">
                    <h4>Donor Login</h4>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label for="mobile">Mobile Number</label>
                            <input type="text" name="mobile" id="mobile" placeholder="Mobile Number" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" placeholder="Password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-danger btn-block">Login</button>
                        <?php if(isset($error)) echo '<p class="text-danger mt-2">'.htmlspecialchars($error).'</p>'; ?>
                    </form>
                    <p class="text-center mt-3">
                        Don't have an account? <a href="donor_signup.php">Sign Up</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../patient/footer.php"; ?>
