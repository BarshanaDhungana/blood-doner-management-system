<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit();
}

$host = 'localhost';
$user = 'root';
$password = '';
$db = 'blood_bank';
$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// --- Functions ---
function getTotal($conn, $table) {
    $res = $conn->query("SELECT COUNT(*) as total FROM $table");
    return $res->fetch_assoc()['total'];
}

function getBloodUnit($conn, $group) {
    $stmt = $conn->prepare("SELECT unit FROM blood_stock WHERE bloodgroup=?");
    $stmt->bind_param("s",$group);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc()['unit'] ?? 0;
}

// --- Handle stock update ---
// action messages (from redirects)
$message = '';
if (!empty($_GET['msg'])) {
    $message = substr($_GET['msg'],0,500);
}
if (isset($_POST['update_stock'])) {
    $bloodgroup = trim($_POST['bloodgroup'] ?? '');
    $unit = intval($_POST['unit'] ?? 0);

    // Basic validation
    $allowed = ['A+','B+','O+','AB+','A-','B-','O-','AB-'];
    if ($bloodgroup === '' || !in_array($bloodgroup, $allowed)) {
        $message = 'Please select a valid blood group.';
    } elseif ($unit <= 0) {
        $message = 'Please enter a valid unit (> 0).';
    } else {
        // Use INSERT ... ON DUPLICATE KEY to add rows if missing and increment otherwise
        $stmt = $conn->prepare("INSERT INTO blood_stock (bloodgroup, unit) VALUES (?, ?) ON DUPLICATE KEY UPDATE unit = unit + VALUES(unit)");
        if ($stmt) {
            $stmt->bind_param("si", $bloodgroup, $unit);
            if ($stmt->execute()) {
                $message = "Stock updated successfully!";
            } else {
                $message = "Failed to update stock: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Failed to prepare statement: " . $conn->error;
        }
    }
}

// --- Fetch data ---
$blood_groups = ['A+','B+','O+','AB+','A-','B-','O-','AB-'];
$donors = $conn->query("SELECT * FROM donors");
$patients = $conn->query("SELECT * FROM patients");
$requests = $conn->query("SELECT r.*, p.first_name, p.last_name FROM blood_requests r LEFT JOIN patients p ON r.patient_id=p.id ORDER BY r.id DESC");
$donations = $conn->query("SELECT d.*, dn.first_name, dn.last_name FROM blood_donations d LEFT JOIN donors dn ON d.donor_id=dn.id ORDER BY d.id DESC");
$stock_res = $conn->query("SELECT bloodgroup, unit FROM blood_stock");

?>

<?php $page_title = 'Admin Panel'; require __DIR__ . '/header.php'; ?>

<div class="wrapper">
<aside class="sidebar">
<ul>
<li><a href="#dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
<li><a href="#donor"><i class="fas fa-user"></i> Donors</a></li>
<li><a href="#patient"><i class="fas fa-user-injured"></i> Patients</a></li>
<li><a href="#donation"><i class="fas fa-hand-holding-medical"></i> Donor Requests</a></li>
<li><a href="#request"><i class="fas fa-sync-alt"></i> Blood Requests</a></li>
<li><a href="#stock"><i class="fas fa-hand-holding-water"></i> Blood Stock</a></li>
</ul>
</aside>

<main class="main_content container-fluid">

<!-- Dashboard -->
<h3 id="dashboard" class="mb-4">Dashboard</h3>
<div class="row">
    <?php foreach($blood_groups as $bg){ ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="h5 mb-2"><?php echo $bg; ?> <i class="fas fa-tint text-danger"></i></div>
                    <div class="display-4"><?php echo getBloodUnit($conn,$bg); ?></div>
                    <div class="text-muted">ml available</div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<div class="row mb-4">
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted">Total Donors</div>
                <h3><?php echo getTotal($conn,'donors'); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted">Total Requests</div>
                <h3><?php echo getTotal($conn,'blood_requests'); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted">Approved Requests</div>
                <h3><?php $res=$conn->query("SELECT COUNT(*) as total FROM blood_requests WHERE status='Approved'"); echo $res->fetch_assoc()['total']; ?></h3>
            </div>
        </div>
    </div>
</div>

<hr>

<!-- Donors -->
<h3 id="donor">Donor Details</h3>
<table class="table table-light table-hover table-bordered table-striped">
<tr><th>Name</th><th>Blood</th><th>Address</th><th>Mobile</th><th>Action</th></tr>
<?php while($d = $donors->fetch_assoc()){ ?>
<tr>
<td><?php echo $d['first_name'].' '.$d['last_name']; ?></td>
<td><?php echo $d['bloodgroup']; ?></td>
<td><?php echo $d['address']; ?></td>
<td><?php echo $d['mobile']; ?></td>
<td>
<a href="edit_donor.php?id=<?php echo $d['id'];?>" class="btn btn-primary btn-sm">Edit</a>
<a href="delete_donor.php?id=<?php echo $d['id'];?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>
</table>

<!-- Patients -->
<h3 id="patient">Patient Details</h3>
<table class="table table-light table-hover table-bordered table-striped">
<tr><th>Name</th><th>Blood</th><th>Age</th><th>Disease</th><th>Mobile</th><th>Action</th></tr>
<?php while($p = $patients->fetch_assoc()){ ?>
<tr>
<td><?php echo $p['first_name'].' '.$p['last_name']; ?></td>
<td><?php echo $p['bloodgroup']; ?></td>
<td><?php echo $p['age']; ?></td>
<td><?php echo $p['disease']; ?></td>
<td><?php echo $p['mobile']; ?></td>
<td>
<a href="edit_patient.php?id=<?php echo $p['id'];?>" class="btn btn-primary btn-sm">Edit</a>
<a href="delete_patient.php?id=<?php echo $p['id'];?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>
</table>

<!-- Donor Requests -->
<h3 id="donation">Donor Requests</h3>
<table class="table table-light table-hover table-bordered table-striped">
<tr><th>Donor</th><th>Blood</th><th>Unit</th><th>Age</th><th>Disease</th><th>Date</th><th>Status</th><th>Action</th></tr>
<?php while($d = $donations->fetch_assoc()){ ?>
<tr>
<td><?php echo $d['first_name'].' '.$d['last_name']; ?></td>
<td><?php echo $d['bloodgroup']; ?></td>
<td><?php echo $d['unit']; ?></td>
<td><?php echo $d['age']; ?></td>
<td><?php echo $d['disease']; ?></td>
<td><?php echo $d['date']; ?></td>
<td><?php echo $d['status']; ?></td>
<td>
<?php if($d['status']=='Pending'){ ?>
<a href="approve_donation.php?id=<?php echo $d['id'];?>" class="btn btn-success btn-sm">Approve</a>
<a href="reject_donation.php?id=<?php echo $d['id'];?>" class="btn btn-danger btn-sm">Reject</a>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>

<!-- Requests -->
<h3 id="request">Blood Requests</h3>
<table class="table table-light table-hover table-bordered table-striped">
<tr><th>Patient</th><th>Blood</th><th>Unit</th><th>Date</th><th>Status</th><th>Action</th></tr>
<?php while($r = $requests->fetch_assoc()){ ?>
<tr>
<td><?php echo $r['first_name'].' '.$r['last_name']; ?></td>
<td><?php echo $r['bloodgroup']; ?></td>
<td><?php echo $r['unit']; ?></td>
<td><?php echo $r['date']; ?></td>
<td><?php echo $r['status']; ?></td>
<td>
<?php if($r['status']=='Pending'){ ?>
<a href="approve_request.php?id=<?php echo $r['id'];?>" class="btn btn-success btn-sm">Approve</a>
<a href="reject_request.php?id=<?php echo $r['id'];?>" class="btn btn-danger btn-sm">Reject</a>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>

<div class="row">
    <div class="col-lg-7">
        <h3 id="stock">Blood Stock</h3>
        <?php if($message) echo "<div class='alert alert-info alert-dismissible fade show'>$message<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button></div>"; ?>
        <div class="card mb-3">
            <div class="card-body">
                <table class="table table-sm table-striped mb-0">
                    <thead><tr><th>Blood Group</th><th>Unit (ml)</th></tr></thead>
                    <tbody>
                    <?php while($row = $stock_res->fetch_assoc()){ echo '<tr><td>'.htmlspecialchars($row['bloodgroup']).'</td><td>'.(int)$row['unit'].'</td></tr>'; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <h3 class="mb-2">Update Blood Stock</h3>
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="form-row align-items-center">
                        <div class="col-7 mb-2">
                            <select name="bloodgroup" class="form-control" required>
                                <option value="" disabled selected>Choose Blood Group</option>
                                <?php foreach($blood_groups as $bg){ echo "<option>$bg</option>"; } ?>
                            </select>
                        </div>
                        <div class="col-5 mb-2">
                            <input type="number" name="unit" class="form-control" placeholder="Unit (ml)" min="1" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="update_stock" class="btn btn-primary btn-block">Update Stock</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</main> <!-- main_content -->
</div> <!-- wrapper -->

<?php require __DIR__ . '/footer.php'; ?>
