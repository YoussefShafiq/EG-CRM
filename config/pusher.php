<?php

require_once __DIR__ . '/../vendor/autoload.php';

// Pusher configuration
$pusher_options = [
    'cluster' => 'eu',
    'useTLS' => true
];

$pusher = new Pusher\Pusher(
    'db4d11b99d8d8af803cb',
    '25574f3b564b46417238',
    '1556104',
    $pusher_options
);
