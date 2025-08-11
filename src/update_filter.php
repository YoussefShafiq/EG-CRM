<?php

require_once '../config/db.php';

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

if (!isset($data['user_id']) || !isset($data['lead_id']) || !isset($data['filter'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request Data']);
    exit;
}

$userId = intval($data['user_id']);
$leadId = intval($data['lead_id']);
$filter = $mysqli->real_escape_string($data['filter']);

try {
    // Check if the filter already exists for this user and lead
    $stmt = $mysqli->prepare("SELECT id, filter FROM filter WHERE user_id = ? AND lead_id = ?");
    $stmt->bind_param('ii', $userId, $leadId);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        // Check if the filter matches the existing one
        $stmt->bind_result($id, $existingFilter);
        $stmt->fetch();
        if ($existingFilter === $filter) {
            // Remove the filter if it's already applied
            $stmt->close();
            $stmt = $mysqli->prepare("DELETE FROM filter WHERE user_id = ? AND lead_id = ?");
            $stmt->bind_param('ii', $userId, $leadId);
            $filterRemoved = true;
        } else {
            // Update existing filter
            $stmt->close();
            $stmt = $mysqli->prepare("UPDATE filter SET filter = ? WHERE user_id = ? AND lead_id = ?");
            $stmt->bind_param('sis', $filter, $userId, $leadId);
            $filterRemoved = false;
        }
    } else {
        // Insert new filter
        $stmt->close();
        $stmt = $mysqli->prepare("INSERT INTO filter (user_id, lead_id, filter) VALUES (?, ?, ?)");
        $stmt->bind_param('iis', $userId, $leadId, $filter);
        $filterRemoved = false;
    }

    if ($stmt->execute() === false) {
        throw new Exception('Database operation error');
    }

    // Fetch updated lead data
    $stmt->close();
    $stmt = $mysqli->prepare("
        SELECT leads.*, filter.filter 
        FROM leads 
        LEFT JOIN filter ON leads.id = filter.lead_id AND filter.user_id = ? 
        WHERE leads.id = ?
    ");
    $stmt->bind_param('ii', $userId, $leadId);
    $stmt->execute();
    $result = $stmt->get_result();
    $leadData = $result->fetch_assoc();

    if ($leadData) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Filter updated successfully',
            'lead' => $leadData,
            'filterRemoved' => $filterRemoved
        ]);
    } else {
        throw new Exception('Lead not found');
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    if (isset($stmt)) $stmt->close();
    $mysqli->close();
}
