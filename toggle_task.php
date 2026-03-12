<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Nieprawid³owe dane']);
    exit;
}

$file = 'tasks.json';
if (!file_exists($file)) {
    http_response_code(500);
    echo json_encode(['error' => 'Brak pliku tasks.json']);
    exit;
}

$tasks = json_decode(file_get_contents($file), true) ?: [];

$found = false;
foreach ($tasks as &$task) {
    if ($task['id'] === $input['id']) {
        $task['done'] = !$task['done'];
        $found = true;
        break;
    }
}

if (!$found) {
    http_response_code(404);
    echo json_encode(['error' => 'Zadanie nie znalezione']);
    exit;
}

file_put_contents($file, json_encode($tasks, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo json_encode(['success' => true]);
