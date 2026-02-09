<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');


$host = "localhost"; 
$user = "YOUR_DATABASE_USER";      // Placeholder
$pass = "YOUR_DATABASE_PASSWORD";  // Placeholder
$db   = "evalock_db";              // Placeholder

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die(json_encode(['success' => false, 'message' => 'DB Fail'])); }

$data = json_decode(file_get_contents('php://input'), true);

$conn->begin_transaction();
try {
    $description = $conn->real_escape_string($data['description']);
    
    // --- UPDATED LOGIC: Capture Creator Email ---
    // If the app sends an email, sanitize it. If not, set it to NULL.
    if (isset($data['creator_email']) && !empty($data['creator_email'])) {
        $email = $conn->real_escape_string($data['creator_email']);
        $creator_value = "'$email'";
    } else {
        $creator_value = "NULL";
    }

    // --- UPDATED QUERY: Insert creator_email into the table ---
    $sql1 = "INSERT INTO presentations (descriptions, creator_email) VALUES ('$description', $creator_value)";
    
    if (!$conn->query($sql1)) throw new Exception("Error: " . $conn->error);
    $presentationId = $conn->insert_id;
    
    foreach ($data['codes'] as $code) {
        $cleanCode = $conn->real_escape_string(trim($code));
        if (!empty($cleanCode)) $conn->query("INSERT INTO presentation_codes (presentation_id, presentation_code) VALUES ($presentationId, '$cleanCode')");
    }
    
    foreach ($data['criteria'] as $criterion) {
        $desc = $conn->real_escape_string(trim($criterion['description']));
        $marks = intval($criterion['marks']);
        $commentsAllowed = $conn->real_escape_string($criterion['comments_allowed']);
        $conn->query("INSERT INTO presentation_criteria (pid, description, marks, comments_allowed) VALUES ($presentationId, '$desc', $marks, '$commentsAllowed')");
    }
    
    $conn->commit();
    
    // --- SEND NOTIFICATION ---
    sendOneSignalNotification("New Presentation: " . $description);
    
    echo json_encode(['success' => true, 'message' => 'Created', 'presentation_id' => $presentationId]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
$conn->close();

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
    curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/ap1/v1/notifications");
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