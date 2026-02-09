<?php
include 'db_connection.php';
header("Access-Control-Allow-Origin: *");
$email = $_POST['email'];
if($email){
    $stmt = $connect->prepare("INSERT INTO download_logs (user_email) VALUES (?)");
    $stmt->bind_param("s", $email);
    $stmt->execute();
}
?>