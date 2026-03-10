<?php
require_once __DIR__ . '/header.php';
if (empty($_SESSION['patient_id'])) { header('Location: /blooddoner/patient/patient_login.php'); exit(); }

$conn = new mysqli('localhost','root','','blood_bank');
if ($conn->connect_error) die('DB connection failed');

$pid = (int)$_SESSION['patient_id'];
$total_req = $conn->query('SELECT COUNT(*) as c FROM blood_requests WHERE patient_id=' . $pid)->fetch_assoc()['c'] ?? 0;
$pending_req = $conn->query("SELECT COUNT(*) as c FROM blood_requests WHERE patient_id={$pid} AND status='Pending'")->fetch_assoc()['c'] ?? 0;
$approved_req = $conn->query("SELECT COUNT(*) as c FROM blood_requests WHERE patient_id={$pid} AND status='Approved'")->fetch_assoc()['c'] ?? 0;

// recent requests for this patient
$req_stmt = $conn->prepare('SELECT id, reason, bloodgroup, unit, date, status FROM blood_requests WHERE patient_id = ? ORDER BY date DESC LIMIT 10');
$req_stmt->bind_param('i', $pid);
$req_stmt->execute();
$req_res = $req_stmt->get_result();


?>

<?php // Left sidebar + main content ?>
<div class="wrapper">
  <aside class="sidebar">
    <ul>
      <li><a href="/blooddoner/patient/patientdashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="/blooddoner/patient/make_request.php"><i class="fas fa-plus-circle"></i> Make Request</a></li>
      <li><a href="/blooddoner/patient/my_requests.php"><i class="fas fa-list"></i> My Requests</a></li>
      <li><a href="/blooddoner/patient/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </aside>

  <main class="main_content container-fluid">
    <div class="d-flex align-items-center mb-3">
      <h2 class="mr-auto">Dashboard</h2>
      <div class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['patient_name'] ?? ''); ?></div>
    </div>

    <div class="row">
      <div class="col-md-4 mb-3">
        <div class="card">
          <div class="card-body">
            <div class="text-muted">Total Requests</div>
            <h3><?php echo (int)$total_req; ?></h3>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card">
          <div class="card-body">
            <div class="text-muted">Pending</div>
            <h3><?php echo (int)$pending_req; ?></h3>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card">
          <div class="card-body">
            <div class="text-muted">Approved</div>
            <h3><?php echo (int)$approved_req; ?></h3>
          </div>
        </div>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-body">
        <h5 class="card-title">Quick Actions</h5>
        <a href="/blooddoner/patient/make_request.php" class="btn btn-primary mr-2"><i class="fas fa-plus"></i> Make Request</a>
        <a href="/blooddoner/patient/my_requests.php" class="btn btn-outline-secondary"><i class="fas fa-list"></i> View My Requests</a>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-body">
        <h5 class="card-title">Recent Requests</h5>
        <div class="table-responsive">
          <table class="table table-striped table-bordered mb-0">
            <thead>
              <tr><th>#</th><th>Reason</th><th>Blood Group</th><th>Unit</th><th>Date</th><th>Status</th></tr>
            </thead>
            <tbody>
              <?php $i=1; while($r = $req_res->fetch_assoc()): ?>
                <tr>
                  <td><?php echo $i++; ?></td>
                  <td><?php echo htmlspecialchars($r['reason']); ?></td>
                  <td><?php echo htmlspecialchars($r['bloodgroup']); ?></td>
                  <td><?php echo (int)$r['unit']; ?></td>
                  <td><?php echo htmlspecialchars($r['date']); ?></td>
                  <td>
                    <?php if($r['status']=='Pending') echo "<span class='label pending'>Pending</span>";
                          elseif($r['status']=='Approved') echo "<span class='label approved'>Approved</span>";
                          else echo "<span class='label rejected'>Rejected</span>"; ?>
                  </td>
                </tr>
              <?php endwhile; $req_stmt->close(); ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </main>
</div>

<?php include __DIR__ . '/footer.php'; ?>
