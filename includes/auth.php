<?php
require_once '../config/db.php';

function authenticate($api_key, $api_password) {
    global $mysqli;

    // Encrypt the api_password
    $encrypted = sha1($api_password);

    // Prepare and execute the query
    $query = "SELECT * FROM api_users WHERE api_key = ? AND api_password = ?";
    $stmt = $mysqli->prepare($query);
    if ($stmt === false) {
        return false; // Database prepare error
    }

    $stmt->bind_param("ss", $api_key, $encrypted);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if a matching user is found
    $authenticated = $result->num_rows > 0;
    $stmt->close();
    
    return $authenticated;
}
