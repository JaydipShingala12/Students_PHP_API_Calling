<?php
header("Content-Type: application/json");
require 'config.php';

// Parse input data
$data = json_decode(file_get_contents("php://input"), true);

if(!$data || !isset($data['id'])){
    echo json_encode(["error" => "Invalid data"]);
    exit;
}

// Only updating name, phone, address, standard here
$stmt = $conn->prepare("UPDATE students SET name = ?, phone = ?, address = ?, standard = ? WHERE id = ?");
$stmt->bind_param("ssssi", $data['name'], $data['phone'], $data['address'], $data['standard'], $data['id']);
if($stmt->execute()){
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => $conn->error]);
}
$conn->close();
?>
