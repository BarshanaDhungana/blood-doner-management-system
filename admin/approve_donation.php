<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: admin_login.php'); exit(); }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { header('Location: admin_panel.php?msg=' . urlencode('Invalid donation id')); exit(); }

$conn = new mysqli('localhost','root','', 'blood_bank');
if ($conn->connect_error) { header('Location: admin_panel.php?msg=' . urlencode('DB connection error')); exit(); }

// fetch donation
$stmt = $conn->prepare('SELECT bloodgroup, unit, status FROM blood_donations WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$row = $res->fetch_assoc()) { $stmt->close(); $conn->close(); header('Location: admin_panel.php?msg=' . urlencode('Donation not found')); exit(); }
$stmt->close();

if ($row['status'] !== 'Pending') {
    $conn->close();
    header('Location: admin_panel.php?msg=' . urlencode('Donation is not pending')); exit();
}

$bg = $row['bloodgroup'];
$add = (int)$row['unit'];

// add to stock
$conn->begin_transaction();
$u = $conn->prepare("INSERT INTO blood_stock (bloodgroup, unit) VALUES (?, ?) ON DUPLICATE KEY UPDATE unit = unit + VALUES(unit)");
$u->bind_param('si', $bg, $add);
if (!$u->execute()) { $conn->rollback(); $u->close(); $conn->close(); header('Location: admin_panel.php?msg=' . urlencode('Failed to update stock')); exit(); }
$u->close();

$upd = $conn->prepare("UPDATE blood_donations SET status='Approved' WHERE id = ?");
$upd->bind_param('i', $id);
if (!$upd->execute()) { $conn->rollback(); $upd->close(); $conn->close(); header('Location: admin_panel.php?msg=' . urlencode('Failed to approve donation')); exit(); }
$upd->close();

$conn->commit();
$conn->close();
header('Location: admin_panel.php?msg=' . urlencode('Donation approved and stock updated')); exit();
?>
