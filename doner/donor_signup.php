<?php
include "../patient/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $bloodgroup = trim($_POST['bloodgroup'] ?? '');
    $address    = trim($_POST['address'] ?? '');
    $mobile     = trim($_POST['mobile'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';

    // validate
    if ($first_name === '' || $last_name === '' || $bloodgroup === '' || $address === '' || $mobile === '' || $email === '' || $password === '') {
        $error = "Please fill all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (preg_match('/\d/', $first_name) || preg_match('/\d/', $last_name)) {
        $error = "Names cannot contain numbers.";
    } elseif (!preg_match('/^(98|97)\d{8}$/', $mobile)) {
        $error = "Mobile number must start with 98 or 97 and contain 10 digits.";
    } else {
        /* Profile picture upload */
        $profile_pic = basename($_FILES['profile_pic']['name']);
        $tmp_name    = $_FILES['profile_pic']['tmp_name'];
        $path        = __DIR__ . '/../uploads/' . $profile_pic;
        move_uploaded_file($tmp_name, $path);

        $sql = "INSERT INTO donors 
            (first_name, last_name, bloodgroup, address, mobile, email, profile_pic, password)
            VALUES
            ('".mysqli_real_escape_string($conn,$first_name)."', '".mysqli_real_escape_string($conn,$last_name)."', '".mysqli_real_escape_string($conn,$bloodgroup)."', '".mysqli_real_escape_string($conn,$address)."', '".mysqli_real_escape_string($conn,$mobile)."', '".mysqli_real_escape_string($conn,$email)."', '".mysqli_real_escape_string($conn,$profile_pic)."', '".mysqli_real_escape_string($conn,$password)."')";

        if (mysqli_query($conn, $sql)) {
            header("Location: donor_login.php");
            exit;
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

$page_title = 'Donor Signup';
include "../patient/header.php";
?>

<div class="container mt-5">
<div class="signup-hero">
    <div class="signup-card">
        <h3 class="signup-title">Blood Donation Branch</h3>
        <p class="signup-sub">Register</p>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <input type="text" name="first_name" placeholder="First Name" class="form-control" required pattern="[A-Za-z ]+" title="Letters and spaces only">
                <input type="text" name="last_name" placeholder="Last Name" class="form-control" required pattern="[A-Za-z ]+" title="Letters and spaces only">
                <select name="bloodgroup" class="form-control" required>
                        <option value="">Select Blood Group</option>
                        <option>O+</option><option>O-</option><option>A+</option><option>A-</option>
                        <option>B+</option><option>B-</option><option>AB+</option><option>AB-</option>
                </select>
                <input type="text" name="mobile" placeholder="Mobile Number" class="form-control" required pattern="(98|97)[0-9]{8}" title="Start with 98 or 97 and 10 digits">
                <input type="email" name="email" placeholder="Email Address" class="form-control" required>
                <input type="password" name="password" placeholder="Password" class="form-control" required>
                <textarea name="address" placeholder="Address" class="form-control full" required></textarea>
                <input type="file" name="profile_pic" class="form-control full" required>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-register btn-block">Register</button>
            </div>
            <?php if(isset($error)) echo '<p class="text-danger mt-2">'.htmlspecialchars($error).'</p>'; ?>
        </form>
        <p class="text-center mt-3">
            Already have an account? <a href="donor_login.php">Click here to login.</a>
        </p>
    </div>
</div>

<?php include "../patient/footer.php"; ?>
