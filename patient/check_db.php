<?php
// DB diagnostic for debugging environment
header('Content-Type: text/plain; charset=utf-8');
echo "DB check for blood_bank\n";
// show request URI for debugging
echo "Request URI: " . ($_SERVER['REQUEST_URI'] ?? '') . "\n";

// include connection
if (!file_exists(__DIR__ . '/db.php')) {
    echo "db.php not found in patient folder.\n";
    exit(1);
}
include __DIR__ . '/db.php';

if (!isset($conn) || !$conn) {
    echo "\nConnection variable \$conn is not set.\n";
    exit(1);
}

if ($conn->connect_error) {
    echo "DB connection error: " . $conn->connect_error . "\n";
    exit(1);
}

echo "MySQL connection OK\n";

$res = mysqli_query($conn, "SHOW TABLES");
if ($res) {
    echo "Tables in blood_bank:\n";
    while ($r = mysqli_fetch_row($res)) {
        echo " - " . $r[0] . "\n";
    }
} else {
    echo "Could not list tables: " . mysqli_error($conn) . "\n";
}

// show number of patients and requests
$p = mysqli_query($conn, "SELECT COUNT(*) AS c FROM patients");
if ($p) { $pc = mysqli_fetch_assoc($p); echo "Patients: " . ($pc['c'] ?? '0') . "\n"; }
$r = mysqli_query($conn, "SELECT COUNT(*) AS c FROM blood_requests");
if ($r) { $rc = mysqli_fetch_assoc($r); echo "Requests: " . ($rc['c'] ?? '0') . "\n"; }

echo "\nDone.\n";
?>
