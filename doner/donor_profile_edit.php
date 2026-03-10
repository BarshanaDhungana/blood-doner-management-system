<?php
session_start();
include "../patient/db.php";

if(!isset($_SESSION['donor_id'])){
    header("Location: donor_login.php");
    exit;
}

$donor_id = $_SESSION['donor_id'];

/* Fetch current donor info */
$donor = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM donors WHERE id='$donor_id'"));

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $bloodgroup = $_POST['bloodgroup'];
    $address    = $_POST['address'];
    $mobile     = $_POST['mobile'];

    /* Handle profile picture update */
    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['name'] != ""){
        $profile_pic = $_FILES['profile_pic']['name'];
        $tmp_name    = $_FILES['profile_pic']['tmp_name'];
        $path        = "uploads/" . $profile_pic;
        move_uploaded_file($tmp_name, $path);
        $pic_sql = ", profile_pic='$profile_pic'";
    } else {
        $pic_sql = ""; // No change
    }

    $sql = "UPDATE donors SET 
            first_name='$first_name', 
            last_name='$last_name', 
            bloodgroup='$bloodgroup',
            address='$address',
            mobile='$mobile'
            $pic_sql
            WHERE id='$donor_id'";

    if(mysqli_query($conn, $sql)){
        header("Location: donor_profile.php");
        exit;
    } else {
        $error = "Update failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Donor Profile</title>
    <link rel="stylesheet" href="../patient/vendor/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h3 class="mb-4 text-center">Edit Profile</h3>

    <?php if(isset($error)) echo '<p class="text-danger">'.$error.'</p>'; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-2">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" value="<?php echo $donor['first_name']; ?>" required>
        </div>
        <div class="mb-2">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" value="<?php echo $donor['last_name']; ?>" required>
        </div>
        <div class="mb-2">
            <label>Blood Group</label>
            <select name="bloodgroup" class="form-control" required>
                <?php
                $groups = ["O+","O-","A+","A-","B+","B-","AB+","AB-"];
                foreach($groups as $group){
                    $selected = ($donor['bloodgroup']==$group) ? "selected" : "";
                    echo "<option value='$group' $selected>$group</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-2">
            <label>Address</label>
            <textarea name="address" class="form-control" required><?php echo $donor['address']; ?></textarea>
        </div>
        <div class="mb-2">
            <label>Mobile</label>
            <input type="text" name="mobile" class="form-control" value="<?php echo $donor['mobile']; ?>" required>
        </div>
        <div class="mb-2">
            <label>Profile Picture (Optional)</label>
            <input type="file" name="profile_pic" class="form-control">
            <?php if($donor['profile_pic']) echo "<img src='uploads/".$donor['profile_pic']."' style='width:100px;margin-top:5px;'>"; ?>
        </div>
        <button type="submit" class="btn btn-primary">Update Profile</button>
        <a href="donor_profile.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
