<?php
require_once '../config/db.php';

header('Content-Type: application/json');

$leadId = isset($_GET['lead_id']) ? intval($_GET['lead_id']) : 0;

if ($leadId <= 0) {
    echo json_encode(['error' => 'Invalid lead ID']);
    exit;
}

$query = "SELECT notes.*, users.email FROM notes inner join users on notes.user_id = users.id WHERE notes.lead_id = ? order by notes.id DESC";
$stmt = $mysqli->prepare($query);
$stmt->bind_param('i', $leadId);
$stmt->execute();
$result = $stmt->get_result();

$notes = [];
while ($row = $result->fetch_assoc()) {
    $notes[] = $row;
}

$stmt->close();
$mysqli->close();

echo json_encode($notes);
