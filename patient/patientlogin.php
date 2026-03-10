<?php
// Backwards-compatible redirect to new login filename
header('Location: patient_login.php', true, 302);
exit();
?>
