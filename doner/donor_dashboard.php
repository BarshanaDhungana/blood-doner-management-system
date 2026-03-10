<?php
session_start();
include "../patient/db.php";

if(!isset($_SESSION['donor_id'])){
    header("Location: donor_login.php");
    exit;
}

$donor_id = $_SESSION['donor_id'];

/* Stats */
$total_donations    = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id'"));
$pending_donations  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id' AND status='Pending'"));
$approved_donations = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id' AND status='Approved'"));
$rejected_donations = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id' AND status='Rejected'"));

/* Requests stats */
$total_requests    = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id'"));
$pending_requests  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id' AND status='Pending'"));
$approved_requests = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id' AND status='Approved'"));
$rejected_requests = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id' AND status='Rejected'"));

$page_title = 'Donor Dashboard';
include "../patient/header.php";
?>

<div class="container mt-4">
    <h2 class="mb-4">Donor Dashboard</h2>
    <div class="row">

        <!-- Total Donations -->
        <div class="col-sm-6 col-md-3 mb-3">
            <a href="my_donations.php" style="text-decoration:none;">
                <div class="card text-white bg-info h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Donations</h5>
                        <p class="card-text display-4 mb-0"><?php echo intval($total_donations); ?></p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Pending Donations -->
        <div class="col-sm-6 col-md-3 mb-3">
            <a href="my_donations.php?status=Pending" style="text-decoration:none;">
                <div class="card text-white bg-primary h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Pending</h5>
                        <p class="card-text display-4 mb-0"><?php echo intval($pending_donations); ?></p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Approved Donations -->
        <div class="col-sm-6 col-md-3 mb-3">
            <a href="my_donations.php?status=Approved" style="text-decoration:none;">
                <div class="card text-white bg-success h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Approved</h5>
                        <p class="card-text display-4 mb-0"><?php echo intval($approved_donations); ?></p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Rejected Donations -->
        <div class="col-sm-6 col-md-3 mb-3">
            <a href="my_donations.php?status=Rejected" style="text-decoration:none;">
                <div class="card text-white bg-danger h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Rejected</h5>
                        <p class="card-text display-4 mb-0"><?php echo intval($rejected_donations); ?></p>
                    </div>
                </div>
            </a>
        </div>

    </div>

    <p class="mt-4">
        <a href="make_request.php" class="btn btn-primary">Make Donation Request</a>
        <a href="donor_profile.php" class="btn btn-secondary">View Profile</a>
    </p>
</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            background-color: #343a40;
            padding-top: 20px;
        }
        .sidebar a {
            color: #fff;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            font-weight: 500;
        }
        .sidebar a:hover {
            background-color: #495057;
            border-radius: 5px;
        }
        .sidebar a i {
            margin-right: 10px;
        }

        /* Main content */
        .main {
            margin-left: 230px;
            padding: 20px;
        }

        .card-summary {
            border-radius: 10px;
            padding: 20px;
            color: #343a40;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            text-align: center;
        }
        .card-summary h5 {
            font-weight: 500;
            margin-bottom: 10px;
        }
        .card-summary p {
            font-size: 1.8rem;
            margin: 0;
            font-weight: bold;
        }

        .btn-action {
            margin-right: 10px;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            color: #fff;
            font-weight: 500;
        }
        .Approved { background-color: #28a745; }
        .Rejected { background-color: #dc3545; }
        .Pending { background-color: #ffc107; color: #212529; }

        .table-responsive { margin-top: 20px; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="#"><i class="fas fa-home"></i> Dashboard</a>
        <a href="#"><i class="fas fa-plus-circle"></i> Make Request</a>
        <a href="#"><i class="fas fa-list"></i> My Requests</a>
        <a href="#"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main content -->
    <div class="main">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Dashboard</h2>
            <span>Welcome, Sita</span>
        </div>

        <!-- Summary cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="card-summary">
                    <h5>Total Requests</h5>
                    <p><?php echo intval($total_requests); ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-summary">
                    <h5>Pending</h5>
                    <p><?php echo intval($pending_requests); ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-summary">
                    <h5>Approved</h5>
                    <p><?php echo intval($approved_requests); ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-summary">
                    <h5>Rejected</h5>
                    <p><?php echo intval($rejected_requests); ?></p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mb-4 p-3">
            <h5>Quick Actions</h5>
            <a href="#" class="btn btn-danger btn-action"><i class="fas fa-plus"></i> Make Request</a>
            <a href="#" class="btn btn-outline-secondary btn-action"><i class="fas fa-list"></i> View My Requests</a>
        </div>

        <!-- Donation Status Breakdown Table -->
        <div class="card p-3 mb-4">
            <h5>Donation Status Breakdown</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>Status</th>
                            <th>Count</th>
                            <th>Percentage</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-info">
                            <td><i class="fas fa-list-ul"></i> Total Donations</td>
                            <td><strong><?php echo intval($total_donations); ?></strong></td>
                            <td>100%</td>
                            <td><a href="my_donations.php" class="btn btn-sm btn-info">View All</a></td>
                        </tr>
                        <tr class="table-primary">
                            <td><i class="fas fa-clock"></i> Pending</td>
                            <td><?php echo intval($pending_donations); ?></td>
                            <td><?php echo $total_donations > 0 ? round(($pending_donations / $total_donations) * 100, 1) : 0; ?>%</td>
                            <td><a href="my_donations.php?status=Pending" class="btn btn-sm btn-primary">View Pending</a></td>
                        </tr>
                        <tr class="table-success">
                            <td><i class="fas fa-check-circle"></i> Approved</td>
                            <td><?php echo intval($approved_donations); ?></td>
                            <td><?php echo $total_donations > 0 ? round(($approved_donations / $total_donations) * 100, 1) : 0; ?>%</td>
                            <td><a href="my_donations.php?status=Approved" class="btn btn-sm btn-success">View Approved</a></td>
                        </tr>
                        <tr class="table-danger">
                            <td><i class="fas fa-times-circle"></i> Rejected</td>
                            <td><?php echo intval($rejected_donations); ?></td>
                            <td><?php echo $total_donations > 0 ? round(($rejected_donations / $total_donations) * 100, 1) : 0; ?>%</td>
                            <td><a href="my_donations.php?status=Rejected" class="btn btn-sm btn-danger">View Rejected</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Requests Table -->
        <div class="card p-3">
            <h5>Recent Requests</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Age</th>
                            <th>Disease</th>
                            <th>Blood Group</th>
                            <th>Unit</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent_requests = mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id' ORDER BY date DESC LIMIT 5");
                        if(mysqli_num_rows($recent_requests) > 0):
                            $count = 1;
                            while($request = mysqli_fetch_assoc($recent_requests)):
                        ?>
                        <tr>
                            <td><?php echo $count++; ?></td>
                            <td><?php echo htmlspecialchars($request['age']); ?></td>
                            <td><?php echo htmlspecialchars($request['disease']); ?></td>
                            <td><?php echo htmlspecialchars($request['bloodgroup']); ?></td>
                            <td><?php echo htmlspecialchars($request['unit']); ?></td>
                            <td><?php echo htmlspecialchars($request['date']); ?></td>
                            <td><span class="status-badge <?php echo $request['status']; ?>"><?php echo htmlspecialchars($request['status']); ?></span></td>
                        </tr>
                        <?php
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="7" class="text-center">No requests found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS + dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
</body>
</html>



<?php include "../patient/footer.php"; ?>
