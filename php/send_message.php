<?php
// Turn off error reporting to prevent JSON corruption
ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json');

// File path
$dataFile = __DIR__ . '/../data/messages.json';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get input
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validate
if (empty($name) || empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Name and message required']);
    exit;
}

// Sanitize
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// Create new message
$newMessage = [
    'name' => $name,
    'text' => $message,
    'date' => date('Y-m-d H:i:s')
];

// Read existing messages
$messages = [];
if (file_exists($dataFile)) {
    $content = file_get_contents($dataFile);
    $messages = json_decode($content, true) ?? [];
}

// Add new message
$messages[] = $newMessage;

// Save (limit to last 50 messages to keep file small)
if (count($messages) > 50) {
    $messages = array_slice($messages, -50);
}

// Write to file
if (file_put_contents($dataFile, json_encode($messages, JSON_PRETTY_PRINT))) {
    echo json_encode([
        'success' => true,
        'message' => 'Message sent',
        'data' => $newMessage
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save message']);
}
?>