<?php
session_start();

// Database connection
$host = 'localhost';
$user = 'root';
$password = '';
$db = 'blood_bank';
$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "Passwords do not match!";
    } else {
        // Check if username already exists
        $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $message = "Username already exists!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt_insert = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
            $stmt_insert->bind_param("ss", $username, $hashed_password);
            if ($stmt_insert->execute()) {
                $message = "Admin registered successfully! <a href='admin_login.php' style='color:white;'>Login here</a>";
            } else {
                $message = "Error: " . $stmt_insert->error;
            }
            $stmt_insert->close();
        }
        $stmt->close();
    }
}
?>

<?php $page_title = 'Admin Registration'; require __DIR__ . '/header.php'; ?>

<div class="container d-flex vh-100 align-items-center justify-content-center" style="background:linear-gradient(90deg,#ff0018 0%, #ff6b6b 100%);">
    <div class="card p-4" style="max-width:420px; width:100%">
        <h3 class="text-center">Admin Registration</h3>
        <?php if($message) echo "<div class='alert alert-warning'>$message</div>"; ?>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-danger mt-3 btn-block">Register</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
