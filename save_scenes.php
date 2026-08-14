<?php
header('Content-Type: application/json');

// Get raw JSON payload from POST request
$input = file_get_contents('php://input');

if (!$input) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'No data received']);
    exit;
}

// Validate JSON syntax
$data = json_decode($input, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
    exit;
}

// Ensure backups directory exists
$backupDir = __DIR__ . '/backups';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

// 1. Create a timestamped backup before updating scenes.json
$timestamp = date('Y-m-d_H-i-s');
$backupFile = $backupDir . "/scenes_backup_{$timestamp}.json";
if (file_exists('scenes.json')) {
    copy('scenes.json', $backupFile);
}

// 2. Rotate backups — keep only the 10 most recent files
$maxBackups = 10;
$backups = glob($backupDir . '/scenes_backup_*.json');

if ($backups && count($backups) > $maxBackups) {
    // Sort files by modification time (oldest first)
    usort($backups, function($a, $b) {
        return filemtime($a) - filemtime($b);
    });

    // Determine how many files to purge
    $filesToDelete = count($backups) - $maxBackups;

    // Delete oldest files
    for ($i = 0; $i < $filesToDelete; $i++) {
        if (file_exists($backups[$i])) {
            unlink($backups[$i]);
        }
    }
}

// 3. Save the new payload to scenes.json
$formattedJson = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
if (file_put_contents('scenes.json', $formattedJson) !== false) {
    echo json_encode(['status' => 'success', 'message' => 'Scenes saved and backups rotated']);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to write scenes.json']);
}