<?php
require_once __DIR__ . '/header.php';
if (!isset($_SESSION['patient_id'])) { header('Location: patient_login.php'); exit(); }

$patient_id = $_SESSION['patient_id'];
$conn = new mysqli('localhost','root','','blood_bank');
if ($conn->connect_error) die('DB connection failed');

// Fetch patient name
$first = $last = $age = null;
$stmt = $conn->prepare('SELECT first_name, last_name, age FROM patients WHERE id = ? LIMIT 1');
if ($stmt) {
        $stmt->bind_param('i', $patient_id);
        $stmt->execute();
        $stmt->bind_result($first, $last, $age);
        $stmt->fetch();
        $stmt->close();
}
$patient_name = trim(($first ?? '') . ' ' . ($last ?? ''));

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $reason = trim($_POST['reason'] ?? '');
        $bloodgroup = trim($_POST['bloodgroup'] ?? '');
        $unit = intval($_POST['unit'] ?? 0);
        if ($reason === '' || $bloodgroup === '' || $unit <= 0) {
                $message = 'Please fill all fields with valid values.';
        } else {
                $status = 'Pending';
                $ins = $conn->prepare('INSERT INTO blood_requests (patient_id, bloodgroup, unit, date, status, reason) VALUES (?, ?, ?, CURDATE(), ?, ?)');
                if ($ins) {
                        $ins->bind_param('isiss', $patient_id, $bloodgroup, $unit, $status, $reason);
                        if ($ins->execute()) {
                                $message = 'Request submitted successfully.';
                        } else {
                                $message = 'Submit failed: ' . $ins->error;
                        }
                        $ins->close();
                } else {
                        $message = 'Query error: ' . $conn->error;
                }
        }
}
$conn->close();
?>

<?php include __DIR__ . '/sidebar.php'; ?>
<main class="main_content container-fluid mt-4">
    <div class="row">
        <div class="col-md-8">
            <h3 class="mb-3">Make Blood Request</h3>
            <?php if ($message): ?>
                <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <div class="card">
                <div class="card-body">
                    <form method="post">
                        <div class="form-group">
                            <label>Reason</label>
                            <input type="text" name="reason" class="form-control" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Blood Group</label>
                                <select name="bloodgroup" class="form-control" required>
                                    <option value="" disabled selected>Select</option>
                                    <option>O+</option><option>O-</option><option>A+</option><option>A-</option>
                                    <option>B+</option><option>B-</option><option>AB+</option><option>AB-</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Unit (ml)</label>
                                <input type="number" name="unit" class="form-control" min="1" required>
                            </div>
                        </div>
                        <button class="btn btn-danger">Submit Request</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Patient</h5>
                    <p class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($patient_name ?: 'N/A'); ?></p>
                    <p class="mb-1"><strong>Age:</strong> <?php echo htmlspecialchars($age ?? 'N/A'); ?></p>
                    <p class="text-muted small">Requests are reviewed by staff. You will be notified when a request is approved.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>

</body>
</html>
