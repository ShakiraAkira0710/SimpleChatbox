<?php
// Turn off error reporting
ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json');

// File path
$dataFile = __DIR__ . '/../data/messages.json';

// Default messages if file doesn't exist
if (!file_exists($dataFile)) {
    $defaultMessages = [[
        'name' => 'Admin',
        'text' => 'Welcome to the chat!',
        'date' => date('Y-m-d H:i:s')
    ]];
    echo json_encode($defaultMessages);
    exit;
}

// Read messages
$content = file_get_contents($dataFile);
$messages = json_decode($content, true);

// If no messages or invalid JSON, return empty array
if (!$messages) {
    echo json_encode([]);
    exit;
}

// Sort by date (newest first)
usort($messages, function($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});

// Return as JSON
echo json_encode($messages);
?>