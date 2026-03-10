<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: admin_login.php'); exit(); }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { header('Location: admin_panel.php?msg=' . urlencode('Invalid id')); exit(); }

$conn = new mysqli('localhost','root','','blood_bank');
if ($conn->connect_error) { header('Location: admin_panel.php?msg=' . urlencode('DB error')); exit(); }

$stmt = $conn->prepare('DELETE FROM patients WHERE id = ?');
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    $stmt->close(); $conn->close();
    header('Location: admin_panel.php?msg=' . urlencode('Patient deleted')); exit();
} else {
    $err = $stmt->error; $stmt->close(); $conn->close();
    header('Location: admin_panel.php?msg=' . urlencode('Delete failed: '.$err)); exit();
}

?>
