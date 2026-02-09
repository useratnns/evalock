<?php
include 'db_connection.php';
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

// Fetches the rubric rules (Marks & whether comments are 'Yes' or 'No')
$query = "SELECT * FROM presentation_criteria";
$result = $connect->query($query);

$data = array();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
?>