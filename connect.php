<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$host = 'localhost';
$user = 'mkalphax_mkalphax_user';
$pass = '@Mk8073#';
$db   = 'mkalphax_mkalphax_license';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    echo json_encode(['status' => false, 'reason' => 'DB Connection failed: ' . mysqli_connect_error()]);
    exit;
}

$user_key = $_REQUEST['user_key'] ?? '';
$package_name = $_REQUEST['package_name'] ?? '';

if (empty($user_key) || empty($package_name)) {
    echo json_encode(['status' => false, 'reason' => 'INVALID_PARAMETER']);
    exit;
}

$query = "SELECT * FROM keys_code WHERE user_key = '$user_key'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo json_encode(['status' => false, 'reason' => 'LICENSE_NOT_FOUND']);
    exit;
}

if ($row['package_name'] != $package_name) {
    echo json_encode(['status' => false, 'reason' => 'PACKAGE_NAME_MISMATCH']);
    exit;
}

if ($row['status'] != 1) {
    echo json_encode(['status' => false, 'reason' => 'LICENSE_BLOCKED']);
    exit;
}

$expiry = new DateTime($row['expired_date']);
$now = new DateTime();
if ($now > $expiry) {
    echo json_encode(['status' => false, 'reason' => 'EXPIRED_KEY']);
    exit;
}

echo json_encode(['status' => true, 'data' => ['expired_date' => $row['expired_date']]]);
?>