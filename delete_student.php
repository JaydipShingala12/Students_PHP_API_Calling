<?php
header("Content-Type: application/json");
require 'config.php';

$data = json_decode(file_get_contents("php://input"), true);
if(!$data || !isset($data['id'])){
    echo json_encode(["error" => "Invalid data"]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param("i", $data['id']);
if($stmt->execute()){
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => $conn->error]);
}
$conn->close();
?>
