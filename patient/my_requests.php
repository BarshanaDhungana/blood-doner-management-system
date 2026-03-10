<?php
// Dashboard-style My Requests
 $page_title = 'My Requests';
 include __DIR__ . '/header.php';
 if (!isset($_SESSION['patient_id'])) { header('Location: patient_login.php'); exit(); }

 $patient_id = (int)($_SESSION['patient_id'] ?? 0);
 $conn = new mysqli('localhost','root','','blood_bank');
 if ($conn->connect_error) die('DB connection failed');

 // counts
 $counts_sql = "SELECT 
         COUNT(*) AS total,
         SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) AS pending,
         SUM(CASE WHEN status='Approved' THEN 1 ELSE 0 END) AS approved,
         SUM(CASE WHEN status='Rejected' THEN 1 ELSE 0 END) AS rejected
 FROM blood_requests WHERE patient_id = ?";
 $cstmt = $conn->prepare($counts_sql);
 $cstmt->bind_param('i', $patient_id);
 $cstmt->execute();
 $cres = $cstmt->get_result()->fetch_assoc();
 $cstmt->close();

 // request list
 $stmt = $conn->prepare("SELECT id, reason, bloodgroup, unit, date, status FROM blood_requests WHERE patient_id = ? ORDER BY date DESC");
 $stmt->bind_param('i', $patient_id);
 $stmt->execute();
 $result = $stmt->get_result();

?>

<?php include __DIR__ . '/sidebar.php'; ?>

<main class="main_content container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">My Requests</h3>
        <a href="make_request.php" class="btn btn-primary">Make New Request</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card">
                <div class="card-body text-center">
                    <div class="text-muted">Total Requests</div>
                    <h4 class="mb-0"><?php echo (int)($cres['total'] ?? 0); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card">
                <div class="card-body text-center">
                    <div class="text-muted">Pending</div>
                    <h4 class="mb-0"><?php echo (int)($cres['pending'] ?? 0); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card">
                <div class="card-body text-center">
                    <div class="text-muted">Approved</div>
                    <h4 class="mb-0"><?php echo (int)($cres['approved'] ?? 0); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card">
                <div class="card-body text-center">
                    <div class="text-muted">Rejected</div>
                    <h4 class="mb-0"><?php echo (int)($cres['rejected'] ?? 0); ?></h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Request History</h5>
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Reason</th>
                            <th>Blood Group</th>
                            <th>Unit</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($row['reason']); ?></td>
                            <td><?php echo htmlspecialchars($row['bloodgroup']); ?></td>
                            <td><?php echo (int)$row['unit']; ?></td>
                            <td><?php echo htmlspecialchars($row['date']); ?></td>
                            <td>
                                <?php if ($row['status'] === 'Pending'): ?>
                                    <span class="label pending">Pending</span>
                                <?php elseif ($row['status'] === 'Approved'): ?>
                                    <span class="label approved">Approved</span>
                                <?php else: ?>
                                    <span class="label rejected">Rejected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        </div>
    </div>

</main>

<?php
$stmt->close();
$conn->close();
include __DIR__ . '/footer.php';
?>
