<?php
include 'db_connection.php';

// 1. Check if file exist
if (!isset($_FILES['file'])) {
    die(json_encode(["error" => "No file uploaded"]));
}

$file = $_FILES['file'];
$uploader = $_POST['uploaded_by'] ?? 'Anonymous';
$fileName = basename($file['name']);
$targetDir = "uploads/";
$targetFilePath = $targetDir . $fileName;

// 2. Move file to "uploads" folder
if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
    // 3. Save info to Database
    $stmt = $connect->prepare("INSERT INTO repository_files (file_name, file_path, uploaded_by) VALUES (?, ?, ?)");
    $fullUrl = "https://example.com/api/" . $targetFilePath; // Update with your domain
    $stmt->bind_param("sss", $fileName, $fullUrl, $uploader);
    
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "url" => $fullUrl]);
    } else {
        echo json_encode(["status" => "db_error", "message" => $stmt->error]);
    }
} else {
    echo json_encode(["status" => "upload_error"]);
}
?>