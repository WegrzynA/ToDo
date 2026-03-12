<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['title'], $data['description'], $data['category'])) {
    echo json_encode(["success" => false, "error" => "Missing fields"]);
    exit;
}

$file = 'tasks.json';
$tasks = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
$tasks = is_array($tasks) ? $tasks : [];

$newTask = [
    'title' => $data['title'],
    'description' => $data['description'],
    'category' => $data['category'],
    'id' => uniqid(),
    'done' => false
];

$tasks[] = $newTask;

if (file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT)) === false) {
    echo json_encode(["success" => false, "error" => "Failed to write"]);
    exit;
}

echo json_encode(["success" => true, "task" => $newTask]);
