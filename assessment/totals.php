<?php
// Saud Alshehri | Student ID 2339287 | CPIT-405
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$totals = [
    'Mohammad' => 4,
    'Fahad' => 3.5,
];

echo json_encode($totals);
