<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: admin_login.php'); exit(); }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$conn = new mysqli('localhost','root','','blood_bank');
if ($conn->connect_error) die('DB connection failed');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $first = trim($_POST['first_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');
    $blood = trim($_POST['bloodgroup'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // basic validation
    if ($first === '' || $last === '' || $blood === '' || $address === '' || $mobile === '' || $email === '') {
        header('Location: admin_panel.php?msg=' . urlencode('All fields are required')); exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: admin_panel.php?msg=' . urlencode('Invalid email')); exit();
    }
    if (preg_match('/\d/', $first) || preg_match('/\d/', $last)) {
        header('Location: admin_panel.php?msg=' . urlencode('Names cannot contain numbers')); exit();
    }
    if (!preg_match('/^(98|97)\d{8}$/', $mobile)) {
        header('Location: admin_panel.php?msg=' . urlencode('Mobile must start with 98 or 97 and be 10 digits')); exit();
    }

    $first = $conn->real_escape_string($first);
    $last = $conn->real_escape_string($last);
    $blood = $conn->real_escape_string($blood);
    $address = $conn->real_escape_string($address);
    $mobile = $conn->real_escape_string($mobile);
    $email = $conn->real_escape_string($email);

    $stmt = $conn->prepare('UPDATE donors SET first_name=?, last_name=?, bloodgroup=?, address=?, mobile=?, email=? WHERE id = ?');
    $stmt->bind_param('ssssssi', $first, $last, $blood, $address, $mobile, $email, $id);
    if ($stmt->execute()) {
        $stmt->close(); $conn->close();
        header('Location: admin_panel.php?msg=' . urlencode('Donor updated')); exit();
    } else {
        $err = $stmt->error; $stmt->close(); $conn->close();
        header('Location: admin_panel.php?msg=' . urlencode('Update failed: '.$err)); exit();
    }
}

$donor = null;
if ($id > 0) {
    $stmt = $conn->prepare('SELECT * FROM donors WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $donor = $res->fetch_assoc();
    $stmt->close();
}

$page_title = 'Edit Donor'; require __DIR__ . '/header.php';
?>
<div class="container main_content mt-4">
  <h3>Edit Donor</h3>
  <?php if (!$donor) { echo '<div class="alert alert-warning">Donor not found.</div>'; require __DIR__.'/footer.php'; exit(); } ?>
  <form method="post">
    <input type="hidden" name="id" value="<?php echo (int)$donor['id']; ?>">
    <div class="form-row">
      <div class="form-group col-md-6"><label>First Name</label><input name="first_name" class="form-control" value="<?php echo htmlspecialchars($donor['first_name']); ?>" required pattern="[A-Za-z ]+" title="Letters and spaces only"></div>
      <div class="form-group col-md-6"><label>Last Name</label><input name="last_name" class="form-control" value="<?php echo htmlspecialchars($donor['last_name']); ?>" required pattern="[A-Za-z ]+" title="Letters and spaces only"></div>
    </div>
    <div class="form-row">
      <div class="form-group col-md-4"><label>Blood Group</label><input name="bloodgroup" class="form-control" value="<?php echo htmlspecialchars($donor['bloodgroup']); ?>" required></div>
      <div class="form-group col-md-8"><label>Mobile</label><input name="mobile" class="form-control" value="<?php echo htmlspecialchars($donor['mobile']); ?>" required pattern="(98|97)[0-9]{8}" title="Start with 98 or 97 and 10 digits"></div>
    </div>
    <div class="form-row">
      <div class="form-group col-md-12"><label>Email</label><input name="email" type="email" class="form-control" value="<?php echo htmlspecialchars($donor['email'] ?? ''); ?>" required></div>
    </div>
    <div class="form-group"><label>Address</label><textarea name="address" class="form-control" required><?php echo htmlspecialchars($donor['address']); ?></textarea></div>
    <button class="btn btn-primary">Save</button>
    <a href="admin_panel.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
<?php require __DIR__ . '/footer.php'; ?>
