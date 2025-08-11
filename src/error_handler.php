<?php

header('Content-Type: application/json');

$errorCode = isset($_GET['code']) ? intval($_GET['code']) : 500;

$errorMessage = '';

switch ($errorCode) {
    case 404:
        $errorMessage = 'Not Found';
        break;
    case 500:
        $errorMessage = 'Internal Server Error';
        break;
    case 403:
        $errorMessage = 'unauthorized Access';
        break;
    default:
        $errorMessage = 'An unexpected error occurred';
        break;
}

log_error($errorMessage);

http_response_code($errorCode);
echo json_encode([
    'code' => $errorCode,
    'status' => 'error',
    'message' => $errorMessage
]);

function log_error($message) {
    $log_file = '../logs/log.txt';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($log_file, "[$timestamp] $message\n", FILE_APPEND);
}

