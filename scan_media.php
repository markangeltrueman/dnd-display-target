<?php
header("Content-Type: application/json");

$basePath = $_SERVER['DOCUMENT_ROOT'] . '/DnD';

// Added 'music' category alongside audio, rooms, visuals, and sfx
$categories = [
    'music'   => ['dir' => '/music',   'exts' => ['mp3', 'wav', 'ogg', 'flac', 'm4a']],
    'audio'   => ['dir' => '/audio',   'exts' => ['mp3', 'wav', 'ogg', 'flac', 'm4a']],
    'rooms'   => ['dir' => '/images',  'exts' => ['png', 'jpg', 'jpeg', 'webp', 'gif']],
    'visuals' => ['dir' => '/movie',   'exts' => ['mp4', 'webm', 'mkv', 'mov', 'gif']],
    'sfx'     => ['dir' => '/sfx',     'exts' => ['mp3', 'wav', 'ogg', 'flac', 'm4a']]
];

function scanDirectory($dirPath, $webPrefix, $allowedExts) {
    $results = [];
    if (!is_dir($dirPath)) return $results;

    $files = scandir($dirPath);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;

        $fullPath = $dirPath . '/' . $file;

        if (is_dir($fullPath)) {
            $results = array_merge($results, scanDirectory($fullPath, $webPrefix . '/' . $file, $allowedExts));
        } else {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, $allowedExts)) {
                $filename = pathinfo($file, PATHINFO_FILENAME);

                $cleanName = preg_replace('/(?<!^)[A-Z]/', ' $0', $filename);
                $cleanName = str_replace(['_', '-'], ' ', $cleanName);

                $results[] = [
                    'name' => trim($cleanName),
                    'filename' => $file,
                    'url' => $webPrefix . '/' . $file
                ];
            }
        }
    }
    return $results;
}

$allMedia = [];

foreach ($categories as $catKey => $catConfig) {
    $fullDir = $basePath . $catConfig['dir'];
    $webDir = '/DnD' . $catConfig['dir'];
    $allMedia[$catKey] = scanDirectory($fullDir, $webDir, $catConfig['exts']);
}

echo json_encode(["status" => "success", "media" => $allMedia]);
?>