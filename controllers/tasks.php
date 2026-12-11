<?php
// Saud Alshehri | Student ID 2339287 | CPIT-405
declare(strict_types=1);
require_once __DIR__ . '/../models/Task.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(array $body, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($body, JSON_INVALID_UTF8_SUBSTITUTE);
}

function handleChange(PDO $db, array $form): void
{
    $action = $form['action'] ?? '';
    if ($action === 'add') {
        $title = is_string($form['title'] ?? null) ? trim($form['title']) : '';
        $description = $form['description'] ?? '';
        if (!preg_match('/^.{1,255}$/us', $title)) {
            throw new InvalidArgumentException('Enter a title of 1–255 characters.');
        }
        if (!is_string($description) || !preg_match('/^.{0,4000}$/us', $description)) {
            throw new InvalidArgumentException('Use at most 4,000 characters for the description.');
        }
        addTask($db, $title, trim($description));
        return;
    }

    $id = filter_var($form['id'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 2147483647],
    ]);
    if ($id === false) {
        throw new InvalidArgumentException('A valid task ID is required.');
    }
    if ($action === 'delete') {
        deleteTask($db, $id);
        return;
    }
    $status = $form['status'] ?? '';
    if ($action === 'status' && in_array($status, ['Pending', 'Completed'], true)) {
        changeTaskStatus($db, $id, $status);
        return;
    }
    throw new InvalidArgumentException('Invalid task action.');
}

$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    respond(['error' => 'Method not allowed.'], 405);
    return;
}
try {
    $db = connectDatabase('cpit405_lab11');
    if ($method === 'POST') handleChange($db, $_POST);
    respond(['tasks' => listTasks($db)]);
} catch (InvalidArgumentException $error) {
    respond(['error' => $error->getMessage()], 400);
} catch (PDOException $error) {
    error_log($error->getMessage());
    respond(['error' => 'Check the MariaDB connection and import the SQL file.'], 500);
}


