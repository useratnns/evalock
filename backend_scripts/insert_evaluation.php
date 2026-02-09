<?php
include 'db_connection.php';
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') { http_response_code(200); exit(); }
header('Content-Type: application/json');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if(isset($data['evaluated_student'])) {
    $student = $data['evaluated_student'];
    $evaluator = $data['evaluated_by'];
    $details = $data['details'];

    foreach($details as $item) {
        $cat_id = $item['category_id'];
        $marks = ($item['obtained_marks'] === "0.0") ? 0 : $item['obtained_marks'];
        $feedback = isset($item['feedback_text']) ? $item['feedback_text'] : ''; 

        $checkQuery = "SELECT id FROM student_evaluation WHERE evaluated_student=? AND evaluated_by=? AND category_id=?";
        $stmtCheck = $connect->prepare($checkQuery);
        $stmtCheck->bind_param("ssi", $student, $evaluator, $cat_id);
        $stmtCheck->execute();
        $stmtCheck->store_result();

        if ($stmtCheck->num_rows > 0) {
            $updateQuery = "UPDATE student_evaluation SET obtained_marks=?, feedback_text=? WHERE evaluated_student=? AND evaluated_by=? AND category_id=?";
            $stmtUpdate = $connect->prepare($updateQuery);
            $stmtUpdate->bind_param("ssssi", $marks, $feedback, $student, $evaluator, $cat_id);
            $stmtUpdate->execute();
        } else {
            $insertQuery = "INSERT INTO student_evaluation (evaluated_student, evaluated_by, category_id, obtained_marks, feedback_text) VALUES (?, ?, ?, ?, ?)";
            $stmtInsert = $connect->prepare($insertQuery);
            $stmtInsert->bind_param("ssiss", $student, $evaluator, $cat_id, $marks, $feedback);
            $stmtInsert->execute();
        }
        $stmtCheck->close();
    }

    // --- SEND NOTIFICATION ---
    sendOneSignalNotification("Grading Updated for: " . $student);

    echo json_encode(["message" => "Sync Complete"]);
} else {
    echo json_encode(["error" => "Invalid Input"]);
}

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