<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($page_title) ? $page_title : 'Blood Bank'; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    
</head>
<body>
<header>
  <nav class="navbar navbar-expand navbar-dark bg-danger fixed-top">
    <a class="navbar-brand" href="admin_panel.php">Blood Bank Admin</a>
    <div class="ml-auto">
      <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) { ?>
        <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
      <?php } else { ?>
        <a href="admin_login.php" class="btn btn-light btn-sm">Login</a>
      <?php } ?>
    </div>
  </nav>
  <div style="height:56px;"></div>
</header>
