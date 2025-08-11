<?php

require_once '../config/db.php';

header('Content-Type: application/json');

try {
    // Fetch user ID from session or other source
    $userId = $_SESSION['user']->id;

    // Fetch leads along with the filter information
    $query = "
        SELECT 
            l.*, 
            COALESCE(f.filter, NULL) as filter
        FROM 
            leads l
        LEFT JOIN 
            filter f 
        ON 
            l.id = f.lead_id AND f.user_id = ?
        order by l.id ASC
            "
    ;

    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('i', $userId);

    if ($stmt->execute() === false) {
        throw new Exception('Database query error');
    }

    $result = $stmt->get_result();
    $leads = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode($leads);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $stmt->close();
    $mysqli->close();
}
