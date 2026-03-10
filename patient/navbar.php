<?php
// Patient navbar (assumes session already started and CSS loaded by patient/header.php)
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <a class="navbar-brand" href="/blooddoner/patient/patientdashboard.php">Blood Bank</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navMenu">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navMenu">
    <ul class="navbar-nav ml-auto">
      <?php if (!empty($_SESSION['patient_id'])): ?>
        <li class="nav-item"><a class="nav-link" href="/blooddoner/patient/patientdashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="/blooddoner/patient/make_request.php">Make Request</a></li>
        <li class="nav-item"><a class="nav-link" href="/blooddoner/patient/my_requests.php">My Requests</a></li>
        <li class="nav-item"><a class="nav-link" href="/blooddoner/patient/logout.php">Logout</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="/blooddoner/patient/patient_login.php">Sign In</a></li>
        <li class="nav-item"><a class="nav-link" href="/blooddoner/patient/patient_register.php">Register</a></li>
      <?php endif; ?>
      <li class="nav-item"><a class="nav-link" href="/blooddoner/doner/donor_login.php">Donor Site</a></li>
      <li class="nav-item"><a class="nav-link" href="/blooddoner/admin/admin_login.php">Admin</a></li>
    </ul>
  </div>
</nav>
