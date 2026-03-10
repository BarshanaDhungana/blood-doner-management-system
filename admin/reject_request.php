<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: admin_login.php'); exit(); }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { header('Location: admin_panel.php?msg=' . urlencode('Invalid request id')); exit(); }

$conn = new mysqli('localhost','root','', 'blood_bank');
if ($conn->connect_error) { header('Location: admin_panel.php?msg=' . urlencode('DB connection error')); exit(); }

$stmt = $conn->prepare('SELECT status FROM blood_requests WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$row = $res->fetch_assoc()) { $stmt->close(); $conn->close(); header('Location: admin_panel.php?msg=' . urlencode('Request not found')); exit(); }
$stmt->close();

if ($row['status'] !== 'Pending') {
    $conn->close();
    header('Location: admin_panel.php?msg=' . urlencode('Request is not pending')); exit();
}

$upd = $conn->prepare("UPDATE blood_requests SET status='Rejected' WHERE id = ?");
$upd->bind_param('i', $id);
if ($upd->execute()) {
    $upd->close(); $conn->close();
    header('Location: admin_panel.php?msg=' . urlencode('Request rejected')); exit();
} else {
    $err = $upd->error;
    $upd->close(); $conn->close();
    header('Location: admin_panel.php?msg=' . urlencode('Failed to reject request: ' . $err)); exit();
}

?>
