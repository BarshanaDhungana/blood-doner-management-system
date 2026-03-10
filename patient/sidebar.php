<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<aside class="sidebar">
  <div class="brand p-3 text-white">
    <a class="navbar-brand" href="/blooddoner/patient/patientdashboard.php">Blood Bank</a>
  </div>
  <ul>
    <li><a href="/blooddoner/patient/patientdashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
    <li><a href="/blooddoner/patient/make_request.php"><i class="fas fa-plus-circle"></i> Make Request</a></li>
    <li><a href="/blooddoner/patient/my_requests.php"><i class="fas fa-list"></i> My Requests</a></li>
    <li><a href="/blooddoner/patient/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</aside>
