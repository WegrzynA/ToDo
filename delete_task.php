<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['id'])) {
    echo json_encode(["success" => false, "error" => "No ID provided"]);
    exit;
}

$file = 'tasks.json';
$tasks = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

$inputId = (string) $data['id'];
$tasks = array_filter($tasks, fn($t) => (string)$t['id'] !== $inputId);
$tasks = array_values($tasks);

if (file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT)) === false) {
    echo json_encode(["success" => false, "error" => "Failed to write to file"]);
    exit;
}

echo json_encode(["success" => true]);
