<?php
header("Content-Type: application/json");
require 'config.php';

$data = json_decode(file_get_contents("php://input"), true);
if(!$data){
    echo json_encode(["error" => "Invalid JSON"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO students (id, name, phone, address, standard) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $data['id'], $data['name'], $data['phone'], $data['address'], $data['standard']);
if($stmt->execute()){
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => $conn->error]);
}
$conn->close();
?>
