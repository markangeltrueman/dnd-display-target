<?php
// MUST BE AT THE VERY TOP OF get_media.php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight OPTIONS requests from electron/browser
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$baseDir = __DIR__;

function getFiles($folder, $extensions) {
    global $baseDir;
    $dir = $baseDir . $folder;
    $results = [];
    
    if (is_dir($dir)) {
        $files = scandir($dir);
        foreach ($files as $file) {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, $extensions)) {
                $results[] = [
                    'name' => pathinfo($file, PATHINFO_FILENAME),
                    'url' => $folder . '/' . $file
                ];
            }
        }
    }
    return $results;
}

$response = [
    'rooms'   => getFiles('/images', ['jpg', 'jpeg', 'png', 'webp']),
    'music'   => getFiles('/music', ['mp3', 'ogg', 'wav']),
    'audio'   => getFiles('/audio', ['mp3', 'ogg', 'wav']),
    'visuals' => getFiles('/movie', ['mp4', 'webm']),
    'sfx'     => getFiles('/sfx', ['mp3', 'ogg', 'wav']), // Added SFX folder
    'weather' => getFiles('/weather', ['mp3', 'ogg', 'wav']) 
];

echo json_encode($response);