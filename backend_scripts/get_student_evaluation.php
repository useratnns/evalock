<?php
include 'db_connection.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

header('Content-Type: application/json');

$student = isset($_GET['student_id']) ? $_GET['student_id'] : '';
$evaluator = isset($_GET['evaluator_id']) ? $_GET['evaluator_id'] : '';

if($student && $evaluator) {
    $query = "SELECT category_id, obtained_marks, feedback_text FROM student_evaluation WHERE evaluated_student=? AND evaluated_by=?";
    $stmt = $connect->prepare($query);
    $stmt->bind_param("ss", $student, $evaluator);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = array();
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
} else {
    echo json_encode([]);
}
?>