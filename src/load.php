
<?php

header('Content-Type: application/json; charset=utf-8');

$filename = $_GET['filename'] ?? 'ma-page';

// Sécuriser le nom
$filename = preg_replace('/[^a-zA-Z0-9_-]/', '', $filename);

$file = '../../pages/' . $filename . '.json';

if (!file_exists($file)) {
    http_response_code(404);
    echo json_encode(['error' => 'Projet introuvable']);
    exit;
}

readfile($file);

?>
