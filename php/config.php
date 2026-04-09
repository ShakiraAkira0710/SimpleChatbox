<?php
// Disable error display to prevent JSON corruption
ini_set('display_errors', 0);
error_reporting(0);

// Set timezone
date_default_timezone_set('Asia/Manila'); // Change to your timezone

// File path
define('JSON_DATA_FILE', __DIR__ . '/../data/messages.json');

// Initialize JSON file if it doesn't exist
if (!file_exists(JSON_DATA_FILE)) {
    $initialData = [
        [
            'name' => 'Admin',
            'text' => 'Welcome to the chat!',
            'date' => date('Y-m-d H:i:s')
        ]
    ];
    file_put_contents(JSON_DATA_FILE, json_encode($initialData, JSON_PRETTY_PRINT));
}

// Get messages function
function getMessages() {
    if (!file_exists(JSON_DATA_FILE)) {
        return [];
    }
    $content = file_get_contents(JSON_DATA_FILE);
    return json_decode($content, true) ?? [];
}

// Save messages function
function saveMessages($messages) {
    return file_put_contents(JSON_DATA_FILE, json_encode($messages, JSON_PRETTY_PRINT));
}

// Sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Set JSON header
header('Content-Type: application/json');
?>