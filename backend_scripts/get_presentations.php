<?php
include 'db_connection.php';
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

$query = "SELECT * FROM presentations";
$result = $connect->query($query);

$data = array();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
?>