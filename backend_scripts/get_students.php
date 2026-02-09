<?php
include 'db_connection.php';
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *"); // Important for Flutter Web/Mobile access

$query = "SELECT * FROM students";
$result = $connect->query($query);

$data = array();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
?>