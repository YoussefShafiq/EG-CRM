<?php

require_once '../config/db.php';
require_once '../config/pusher.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

$input = file_get_contents('php://input');

if (empty($input)) {
    echo json_encode(['status' => 'error', 'message' => 'No data received']);
    exit;
}

$data = json_decode($input, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON data']);
    exit;
}

if (!isset($data['lead_id']) || !isset($data['note']) || !isset($data['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request Data']);
    exit;
}

$leadId = intval($data['lead_id']);
$user_id = intval($data['user_id']);
$note = $data['note'];

try {
    $result = $mysqli->query("SELECT * FROM leads WHERE id = $leadId");
    if ($result->num_rows === 0) {
        throw new Exception('Lead not found');
    }

    $stmt = $mysqli->prepare("INSERT INTO notes (user_id, lead_id, note) VALUES (?, ?, ?)");
    $stmt->bind_param('iis', $user_id, $leadId, $note);

    if ($stmt->execute() === false) {
        throw new Exception('Database update error');
    }

    $newNoteId = $stmt->insert_id;

    $result = $mysqli->query("SELECT notes.*, users.email FROM notes inner join users on notes.user_id = users.id WHERE notes.id = $newNoteId");
    $newNote = $result->fetch_assoc();

    // Include timestamp for the new note
    $newNote['timestamp'] = date('Y-m-d H:i:s'); // Or format it as needed

    echo json_encode([
        'status' => 'success',
        'message' => 'Note Added Successfully',
        'new_note' => $newNote
    ]);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    if (isset($stmt)) $stmt->close();
    $mysqli->close();
}

?>
