<?php
include 'db_connection.php';
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
$result = $connect->query("SELECT * FROM download_logs ORDER BY download_time DESC");
$data = [];
while ($row = $result->fetch_assoc()) { $data[] = $row; }
echo json_encode($data);
?>