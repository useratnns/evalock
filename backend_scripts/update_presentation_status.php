<?php
include 'db_connection.php';

$id = $_POST['id'];
$type = $_POST['type']
$value = $_POST['value']; 

if ($type == 'visibility') {
    $stmt = $connect->prepare("UPDATE presentations SET is_visible = ? WHERE id = ?");
} else {
    $stmt = $connect->prepare("UPDATE presentations SET are_results_visible = ? WHERE id = ?");
}

$stmt->bind_param("ii", $value, $id);

if ($stmt->execute()) {
    // --- SEND NOTIFICATION ---
    if ($type == 'results' && $value == '1') {
        sendOneSignalNotification("Results Released! Check your stats now.");
    }
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$connect->close();

function sendOneSignalNotification($message) {
    $app_id = "YOUR_ONESIGNAL_APP_ID";       // Placeholder
    $rest_api_key = "YOUR_ONESIGNAL_REST_KEY"; // Placeholder
    $content = array("en" => $message);
    $fields = array(
        'app_id' => $app_id,
        'included_segments' => array('All'),
        'contents' => $content
    );
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8', 'Authorization: Basic ' . $rest_api_key));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

    $response = curl_exec($ch);
    curl_close($ch);
}
?>