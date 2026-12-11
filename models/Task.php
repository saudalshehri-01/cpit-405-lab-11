<?php
// Saud Alshehri | Student ID 2339287 | CPIT-405
declare(strict_types=1);

function connectDatabase(?string $database = null): PDO
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
    if ($database !== null) {
        $dsn .= ";dbname=$database";
    }

    return new PDO($dsn, getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function listTasks(PDO $db): array
{
    return $db->query('SELECT id, title, description, status FROM tasks ORDER BY id DESC')->fetchAll();
}

function addTask(PDO $db, string $title, string $description): void
{
    $query = $db->prepare('INSERT INTO tasks (title, description) VALUES (?, ?)');
    $query->execute([$title, $description]);
}

function changeTaskStatus(PDO $db, int $id, string $status): void
{
    $query = $db->prepare('UPDATE tasks SET status = ? WHERE id = ?');
    $query->execute([$status, $id]);
}

function deleteTask(PDO $db, int $id): void
{
    $query = $db->prepare('DELETE FROM tasks WHERE id = ?');
    $query->execute([$id]);
}

