<?php

require_once '../config/db.php';
require_once '../config/pusher.php';


header('Content-Type: application/json');

// Ensure the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

// Retrieve the JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (json_last_error() !== JSON_ERROR_NONE || !isset($data['lead_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
    exit;
}

$leadId = $data['lead_id'];
$assignedTo = $_SESSION['user']->id; // Assuming user ID is stored in session

// Start transaction
$mysqli->begin_transaction();

try {
    // Check if the lead exists and is not already claimed
    $result = $mysqli->query("SELECT assigned_to FROM leads WHERE id = $leadId FOR UPDATE");
    if ($result === false) {
        throw new Exception('Error executing query: ' . $mysqli->error);
    }

    if ($result->num_rows === 0) {
        throw new Exception('Lead not found');
    }

    $lead = $result->fetch_assoc();
    if ($lead['assigned_to'] !== NULL) {
        throw new Exception('Lead already claimed');
    }

    // Update the lead in the database
    $stmt = $mysqli->prepare("UPDATE leads SET assigned_to = ? WHERE id = ?");
    if ($stmt === false) {
        throw new Exception('Prepare statement error: ' . $mysqli->error);
    }

    $stmt->bind_param('ii', $assignedTo, $leadId);
    if ($stmt->execute() === false) {
        throw new Exception('Database update error: ' . $stmt->error);
    }

    // Fetch updated lead data
    $result = $mysqli->query("SELECT * FROM leads WHERE id = $leadId");
    if ($result === false) {
        throw new Exception('Error fetching updated lead data: ' . $mysqli->error);
    }

    $updatedLead = $result->fetch_assoc();
    if (!$updatedLead) {
        throw new Exception('Error fetching updated lead: ' . $mysqli->error);
    }

    // Trigger the event to notify Pusher
    $pusherResult = $pusher->trigger('leads', 'lead-updated', ['lead' => $updatedLead]);

    // Commit transaction
    $mysqli->commit();

    echo json_encode(['status' => 'success', 'message' => 'Lead claimed successfully']);
} catch (Exception $e) {
    $mysqli->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    if (isset($stmt)) $stmt->close();
    $mysqli->close();
}
