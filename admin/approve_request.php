<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: admin_login.php'); exit(); }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { header('Location: admin_panel.php?msg=' . urlencode('Invalid request id')); exit(); }

$conn = new mysqli('localhost','root','', 'blood_bank');
if ($conn->connect_error) { header('Location: admin_panel.php?msg=' . urlencode('DB connection error')); exit(); }

// fetch request
$stmt = $conn->prepare('SELECT bloodgroup, unit, status FROM blood_requests WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$row = $res->fetch_assoc()) { $stmt->close(); $conn->close(); header('Location: admin_panel.php?msg=' . urlencode('Request not found')); exit(); }
$stmt->close();

if ($row['status'] !== 'Pending') {
    $conn->close();
    header('Location: admin_panel.php?msg=' . urlencode('Request is not pending')); exit();
}

$bg = $row['bloodgroup'];
$need = (int)$row['unit'];

// check stock
$s = $conn->prepare('SELECT unit FROM blood_stock WHERE bloodgroup = ? FOR UPDATE');
$conn->begin_transaction();
$s->bind_param('s', $bg);
$s->execute();
$r = $s->get_result();
$stock = $r->fetch_assoc();
if (!$stock) {
    $conn->rollback();
    $s->close(); $conn->close();
    header('Location: admin_panel.php?msg=' . urlencode('No stock record for ' . $bg)); exit();
}
$available = (int)$stock['unit'];
if ($available < $need) {
    $conn->rollback();
    $s->close(); $conn->close();
    header('Location: admin_panel.php?msg=' . urlencode('Insufficient stock for ' . $bg)); exit();
}

// deduct stock and approve
$new = $available - $need;
$u = $conn->prepare('UPDATE blood_stock SET unit = ? WHERE bloodgroup = ?');
$u->bind_param('is', $new, $bg);
if (!$u->execute()) { $conn->rollback(); $u->close(); $s->close(); $conn->close(); header('Location: admin_panel.php?msg=' . urlencode('Failed to update stock')); exit(); }
$u->close();

$upd = $conn->prepare("UPDATE blood_requests SET status='Approved' WHERE id = ?");
$upd->bind_param('i', $id);
if (!$upd->execute()) { $conn->rollback(); $upd->close(); $s->close(); $conn->close(); header('Location: admin_panel.php?msg=' . urlencode('Failed to approve request')); exit(); }
$upd->close();

$conn->commit();
$s->close();
$conn->close();
header('Location: admin_panel.php?msg=' . urlencode('Request approved and stock updated')); exit();

?>
