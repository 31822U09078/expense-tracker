<?php
require_once 'config/database.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}


$type = isset($_GET['type']) ? $_GET['type'] : 'monthly';
$data = getReportData($conn, $type);

header('Content-Type: application/json');
echo json_encode($data);
?>