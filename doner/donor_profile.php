<?php
session_start();
include "../patient/db.php";

if(!isset($_SESSION['donor_id'])){
        header("Location: donor_login.php");
        exit;
}

$donor_id = $_SESSION['donor_id'];

/* Donor info */
$donor = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM donors WHERE id='$donor_id'"));

/* Donations */
$donations = mysqli_query($conn, "SELECT * FROM blood_donations WHERE donor_id='$donor_id' ORDER BY date DESC");

$page_title = 'Donor Profile';
include "../patient/header.php";
?>

<div class="container">
    <div class="row">
        <div class="col-lg-4 col-md-5 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <img src="../uploads/<?php echo htmlspecialchars($donor['profile_pic']); ?>" alt="Profile" class="img-fluid rounded-circle mb-3" style="width:140px;height:140px;object-fit:cover;">
                    <h5 class="card-title mb-1"><?php echo htmlspecialchars($donor['first_name'].' '.$donor['last_name']); ?></h5>
                    <p class="text-muted mb-1">Blood Group: <strong><?php echo htmlspecialchars($donor['bloodgroup']); ?></strong></p>
                    <p class="text-muted mb-1">Mobile: <?php echo htmlspecialchars($donor['mobile']); ?></p>
                    <p class="text-muted"><?php echo htmlspecialchars($donor['address']); ?></p>
                    <a href="donor_profile_edit.php" class="btn btn-warning btn-block">Edit Profile</a>
                </div>
            </div>
        </div>

        <div class="col-lg-8 col-md-7">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Blood Donation History</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Disease</th>
                                    <th>Age</th>
                                    <th>Blood Group</th>
                                    <th>Unit (ml)</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($donations) > 0){
                                    while($row = mysqli_fetch_assoc($donations)){ ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['disease']); ?></td>
                                            <td><?php echo htmlspecialchars($row['age']); ?></td>
                                            <td><?php echo htmlspecialchars($row['bloodgroup']); ?></td>
                                            <td><?php echo htmlspecialchars($row['unit']); ?></td>
                                            <td><?php echo htmlspecialchars($row['date']); ?></td>
                                            <td>
                                                <?php
                                                $status = $row['status'];
                                                if($status == 'Approved') echo '<span class="badge badge-success">Approved</span>';
                                                elseif($status == 'Rejected') echo '<span class="badge badge-danger">Rejected</span>';
                                                else echo '<span class="badge badge-primary">Pending</span>';
                                                ?>
                                            </td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr><td colspan="6" class="text-center">No donations yet</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../patient/footer.php"; ?>
