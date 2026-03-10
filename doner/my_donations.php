<?php
session_start();
include "../patient/db.php";

if(!isset($_SESSION['donor_id'])){
    header("Location: donor_login.php");
    exit;
}

$donor_id = $_SESSION['donor_id'];

/* Check if a status filter is applied via GET parameter */
$status_filter = "";
$page_title = "My Donations";
if(isset($_GET['status']) && in_array($_GET['status'], ['Pending','Approved','Rejected'])){
    $status = $_GET['status'];
    $status_filter = " AND status='$status'";
    $page_title = "$status Donations";
}

/* Fetch donation records */
$sql = "SELECT * FROM blood_donations WHERE donor_id='$donor_id' $status_filter ORDER BY date DESC";
$result = mysqli_query($conn, $sql);

/* Get stats for summary */
$total_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id'"));
$pending_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id' AND status='Pending'"));
$approved_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id' AND status='Approved'"));
$rejected_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id' AND status='Rejected'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
            border-radius: 0 0 20px 20px;
        }

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: none;
            transition: transform 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-card h5 {
            color: #495057;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .stats-card .stat-number {
            font-size: 2rem;
            font-weight: bold;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .table thead th {
            background-color: #343a40;
            color: white;
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
            transform: scale(1.01);
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-approved {
            background-color: #28a745;
            color: white;
        }

        .status-rejected {
            background-color: #dc3545;
            color: white;
        }

        .status-pending {
            background-color: #ffc107;
            color: #212529;
        }

        .blood-group-badge {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
            padding: 6px 12px;
            border-radius: 15px;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .filter-buttons {
            margin-bottom: 20px;
        }

        .filter-btn {
            margin: 0 5px;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .back-btn {
            border-radius: 25px;
            padding: 10px 30px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.3);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
    </style>
</head>
<body>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="text-center mb-0">
                        <i class="fas fa-tint mr-3"></i>
                        <?php echo $page_title; ?>
                    </h1>
                </div>
            </div>
        </div>
    </div>

    <div class="container">

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <h5><i class="fas fa-list-ul text-info"></i> Total</h5>
                    <div class="stat-number text-info"><?php echo $total_count; ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <h5><i class="fas fa-clock text-primary"></i> Pending</h5>
                    <div class="stat-number text-primary"><?php echo $pending_count; ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <h5><i class="fas fa-check-circle text-success"></i> Approved</h5>
                    <div class="stat-number text-success"><?php echo $approved_count; ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center">
                    <h5><i class="fas fa-times-circle text-danger"></i> Rejected</h5>
                    <div class="stat-number text-danger"><?php echo $rejected_count; ?></div>
                </div>
            </div>
        </div>

        <!-- Filter Buttons -->
        <div class="filter-buttons text-center">
            <a href="my_donations.php" class="btn btn-outline-info filter-btn">
                <i class="fas fa-list-ul"></i> All Donations
            </a>
            <a href="my_donations.php?status=Pending" class="btn btn-outline-primary filter-btn">
                <i class="fas fa-clock"></i> Pending
            </a>
            <a href="my_donations.php?status=Approved" class="btn btn-outline-success filter-btn">
                <i class="fas fa-check-circle"></i> Approved
            </a>
            <a href="my_donations.php?status=Rejected" class="btn btn-outline-danger filter-btn">
                <i class="fas fa-times-circle"></i> Rejected
            </a>
        </div>

        <!-- Donations Table -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-tint"></i> Blood Group</th>
                            <th><i class="fas fa-flask"></i> Unit (ml)</th>
                            <th><i class="fas fa-birthday-cake"></i> Age</th>
                            <th><i class="fas fa-stethoscope"></i> Disease</th>
                            <th><i class="fas fa-calendar-alt"></i> Date</th>
                            <th><i class="fas fa-info-circle"></i> Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td>
                                    <strong><?php echo $row['id']; ?></strong>
                                </td>
                                <td>
                                    <span class="blood-group-badge"><?php echo $row['bloodgroup']; ?></span>
                                </td>
                                <td>
                                    <span class="badge badge-secondary"><?php echo $row['unit']; ?> ml</span>
                                </td>
                                <td><?php echo $row['age']; ?> years</td>
                                <td><?php echo htmlspecialchars($row['disease']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                                <td>
                                    <?php
                                    if($row['status'] == 'Approved') {
                                        echo '<span class="status-badge status-approved"><i class="fas fa-check-circle"></i> Approved</span>';
                                    } elseif($row['status'] == 'Rejected') {
                                        echo '<span class="status-badge status-rejected"><i class="fas fa-times-circle"></i> Rejected</span>';
                                    } else {
                                        echo '<span class="status-badge status-pending"><i class="fas fa-clock"></i> Pending</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h4>No donations found</h4>
                                <p>You haven't made any <?php echo isset($status) ? strtolower($status) : ''; ?> donation requests yet.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Back Button -->
        <div class="text-center">
            <a href="donor_dashboard.php" class="btn back-btn">
                <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Bootstrap JS + dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
</body>
</html>
