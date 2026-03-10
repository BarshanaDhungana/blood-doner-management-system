<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: admin_login.php'); exit(); }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$conn = new mysqli('localhost','root','','blood_bank');
if ($conn->connect_error) die('DB connection failed');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $first = $conn->real_escape_string($_POST['first_name'] ?? '');
    $last = $conn->real_escape_string($_POST['last_name'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $blood = $conn->real_escape_string($_POST['bloodgroup'] ?? '');
    $disease = $conn->real_escape_string($_POST['disease'] ?? '');
    $mobile = $conn->real_escape_string($_POST['mobile'] ?? '');
    $address = $conn->real_escape_string($_POST['address'] ?? '');

    $stmt = $conn->prepare('UPDATE patients SET first_name=?, last_name=?, age=?, bloodgroup=?, disease=?, mobile=?, address=? WHERE id = ?');
    $stmt->bind_param('ssissssi', $first, $last, $age, $blood, $disease, $mobile, $address, $id);
    if ($stmt->execute()) {
        $stmt->close(); $conn->close();
        header('Location: admin_panel.php?msg=' . urlencode('Patient updated')); exit();
    } else {
        $err = $stmt->error; $stmt->close(); $conn->close();
        header('Location: admin_panel.php?msg=' . urlencode('Update failed: '.$err)); exit();
    }
}

$patient = null;
if ($id > 0) {
    $stmt = $conn->prepare('SELECT * FROM patients WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $patient = $res->fetch_assoc();
    $stmt->close();
}

$page_title = 'Edit Patient'; require __DIR__ . '/header.php';
?>
<div class="container main_content mt-4">
  <h3>Edit Patient</h3>
  <?php if (!$patient) { echo '<div class="alert alert-warning">Patient not found.</div>'; require __DIR__.'/footer.php'; exit(); } ?>
  <form method="post">
    <input type="hidden" name="id" value="<?php echo (int)$patient['id']; ?>">
    <div class="form-row">
      <div class="form-group col-md-6"><label>First Name</label><input name="first_name" class="form-control" value="<?php echo htmlspecialchars($patient['first_name']); ?>"></div>
      <div class="form-group col-md-6"><label>Last Name</label><input name="last_name" class="form-control" value="<?php echo htmlspecialchars($patient['last_name']); ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group col-md-3"><label>Age</label><input name="age" type="number" class="form-control" value="<?php echo (int)$patient['age']; ?>"></div>
      <div class="form-group col-md-3"><label>Blood Group</label><input name="bloodgroup" class="form-control" value="<?php echo htmlspecialchars($patient['bloodgroup']); ?>"></div>
      <div class="form-group col-md-6"><label>Mobile</label><input name="mobile" class="form-control" value="<?php echo htmlspecialchars($patient['mobile']); ?>"></div>
    </div>
    <div class="form-group"><label>Disease</label><input name="disease" class="form-control" value="<?php echo htmlspecialchars($patient['disease']); ?>"></div>
    <div class="form-group"><label>Address</label><textarea name="address" class="form-control"><?php echo htmlspecialchars($patient['address']); ?></textarea></div>
    <button class="btn btn-primary">Save</button>
    <a href="admin_panel.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
<?php require __DIR__ . '/footer.php'; ?>
