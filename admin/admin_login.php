<?php
session_start();

// If already logged in, redirect to admin panel
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_panel.php');
    exit();
}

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

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($res->num_rows > 0) {
        $admin = $res->fetch_assoc();
        // Verify password (stored as hash in DB)
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: admin_panel.php');
            exit();
        } else {
            $message = "Incorrect password!";
        }
    } else {
        $message = "Username not found!";
    }
    $stmt->close();
}
?>

<?php $page_title = 'Admin Login'; require __DIR__ . '/header.php'; ?>

<div class="container d-flex vh-100 align-items-center justify-content-center">
    <div class="card p-4" style="max-width:420px; width:100%">
        <h3 class="text-center">Admin Login</h3>
        <?php if($message) echo "<div class='alert alert-danger'>$message</div>"; ?>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-danger btn-block">Login</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
