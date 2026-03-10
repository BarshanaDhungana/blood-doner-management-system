<?php
session_start();
include "../patient/db.php";

if(!isset($_SESSION['donor_id'])){
    header("Location: donor_login.php");
    exit;
}

$donor_id = $_SESSION['donor_id'];
$error = $success = "";

// Get donor's blood group from database
$donor = mysqli_fetch_assoc(mysqli_query($conn, "SELECT bloodgroup FROM donors WHERE id='$donor_id'"));
$donor_bloodgroup = $donor['bloodgroup'];

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $age     = $_POST['age'];
    $disease = $_POST['disease'];
    $unit    = $_POST['unit'];

    $sql = "INSERT INTO blood_donations
            (donor_id, bloodgroup, unit, age, disease, status, date)
            VALUES
            ('$donor_id', '$donor_bloodgroup', '$unit', '$age', '$disease', 'Pending', NOW())";

    if(mysqli_query($conn, $sql)){
        $success = "Blood donation request submitted successfully!";
    } else {
        $error = "Failed to submit request: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Make Blood Donation Request</title>
    <link rel="stylesheet" href="../patient/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2f4f7;
        }

        .request-card {
            width: 400px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            background-color: #fff;
            padding: 30px;
        }

        .request-card .card-header {
            background-color: #dc3545;
            color: #fff;
            text-align: center;
            font-weight: bold;
            font-size: 1.2rem;
            border-radius: 10px 10px 0 0;
            padding: 15px;
            margin: -30px -30px 20px -30px;
        }

        .form-group label {
            font-weight: 500;
        }

        .btn-submit {
            background-color: #dc3545;
            color: #fff;
            width: 48%;
        }

        .btn-submit:hover {
            background-color: #c82333;
            color: #fff;
        }

        .btn-cancel {
            background-color: #6c757d;
            color: #fff;
            width: 48%;
        }

        .btn-cancel:hover {
            background-color: #5a6268;
            color: #fff;
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
        }

    </style>
</head>
<body>
<div class="d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="request-card">
        <div class="card-header">Make Blood Donation Request</div>

        <?php if($error) echo "<div class='message text-danger'>$error</div>"; ?>
        <?php if($success) echo "<div class='message text-success'>$success</div>"; ?>

        <form method="POST">
            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" name="age" class="form-control" placeholder="Enter your age" required>
            </div>

            <div class="form-group">
                <label for="disease">Disease (if any)</label>
                <input type="text" name="disease" class="form-control" placeholder="None">
            </div>

            <div class="form-group">
                <label for="bloodgroup">Blood Group</label>
                <input type="text" class="form-control" value="<?php echo $donor_bloodgroup; ?>" readonly>
            </div>

            <div class="form-group">
                <label for="unit">Unit (ml)</label>
                <input type="number" name="unit" class="form-control" placeholder="Enter units of blood" required>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="submit" class="btn btn-submit"><i class="fas fa-check"></i> Submit</button>
                <a href="donor_dashboard.php" class="btn btn-cancel"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>
</div>

<script src="../patient/vendor/jquery-3.2.1.slim.min.js"></script>
<script src="../patient/vendor/popper.min.js"></script>
<script src="../patient/vendor/bootstrap.min.js"></script>
</body>
</html>
