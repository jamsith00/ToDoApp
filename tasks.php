<?php
// backend/api/tasks.php

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PATCH, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Fetch 5 recent tasks
        $stmt = $pdo->prepare("SELECT * FROM task WHERE status = 0 ORDER BY created_at DESC LIMIT 5");
        $stmt->execute();
        $tasks = $stmt->fetchAll();
        echo json_encode($tasks);
        break;

    case 'POST':
        // Add a new task
        $data = json_decode(file_get_contents("php://input"), true);
        $title = trim($data['title'] ?? '');
        $description = trim($data['description'] ?? '');

        // Validate both fields
        if (empty($title) || empty($description)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Please complete all fields'
            ]);
            exit;
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO task (title, description) VALUES (?, ?)");
            $stmt->execute([$title, $description]);

            echo json_encode([
                'status' => 'success',
                'message' => 'Task added successfully'
            ]);
        } catch (PDOException $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        }
        break;

    case 'PATCH':
        // Mark task as done
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'] ?? 0;

        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'Task ID required']);
            exit;
        }

        try {
            $stmt = $pdo->prepare("UPDATE task SET status = 1 WHERE id = ?");
            $stmt->execute([$id]);

            echo json_encode(['status' => 'success', 'message' => 'Task marked as done']);
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'OPTIONS':
        // For CORS preflight
        http_response_code(204);
        break;

    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
        break;
}
