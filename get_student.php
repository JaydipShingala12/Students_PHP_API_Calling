<?php
header("Content-Type: application/json");
require 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id == 0) {
    echo json_encode(['error' => 'Invalid ID']);
    exit;
}
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
echo json_encode($result->fetch_assoc());
$conn->close();
?>
