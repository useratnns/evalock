<?php
include 'db_connection.php';

$sql = "SELECT * FROM repository_files ORDER BY id DESC";
$result = $connect->query($sql);

$files = array();
while ($row = $result->fetch_assoc()) {
    $files[] = $row;
}

echo json_encode($files);
?>