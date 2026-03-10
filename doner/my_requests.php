<?php
session_start();
include "../patient/db.php";

if(!isset($_SESSION['donor_id'])){
    header("Location: donor_login.php");
    exit;
}

$donor_id = $_SESSION['donor_id'];

$status_filter = "";
if(isset($_GET['status']) && in_array($_GET['status'], ['Pending','Approved','Rejected'])){
    $status = $_GET['status'];
    $status_filter = " AND status='$status'";
}

$sql = "SELECT * FROM blood_donations WHERE donor_id='$donor_id' $status_filter ORDER BY date DESC";
$result = mysqli_query($conn, $sql);
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $age     = $_POST['age'];
    $disease = $_POST['disease'];
    $unit    = $_POST['unit'];

    $sql = "INSERT INTO blood_donations
            (donor_id, bloodgroup, unit, age, disease, status, date)
            VALUES
            ('$donor_id', '$donor_bloodgroup', '$unit', '$age', '$disease', 'Pending', NOW())";

    if(mysqli_query($conn, $sql)){
        // Redirect after successful insert to prevent multiple submissions
        header("Location: make_donation_request.php?success=1");
        exit;
    } else {
        $error = "Failed to submit request: " . mysqli_error($conn);
    }
}

// Show success message if redirected
$success = "";
if(isset($_GET['success']) && $_GET['success'] == 1){
    $success = "Blood donation request submitted successfully!";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>My Blood Requests</title>
    <link rel="stylesheet" href="../patient/vendor/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h3 class="mb-4 text-center">My Blood Requests</h3>

    <table class="table table-bordered table-hover">
        <thead class="table-info">
            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Patient Age</th>
                <th>Reason</th>
                <th>Blood Group</th>
                <th>Unit</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['age']; ?></td>
                    <td><?php echo $row['disease']; ?></td>
                    <td><?php echo $row['bloodgroup']; ?></td>
                    <td><?php echo $row['unit']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td>
                        <?php
                        if($row['status'] == 'Approved') echo '<span class="badge bg-success">Approved</span>';
                        elseif($row['status'] == 'Rejected') echo '<span class="badge bg-danger">Rejected</span>';
                        else echo '<span class="badge bg-warning text-dark">Pending</span>';
                        ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center">No requests found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <a href="donor_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>
</body>
</html>
