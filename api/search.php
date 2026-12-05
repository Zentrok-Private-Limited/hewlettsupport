<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$printers = require __DIR__ . '/../config/printers.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($q !== '') {
    $qLower = strtolower($q);
    $filtered = array_filter($printers, function ($item) use ($qLower) {
        return stripos($item, $qLower) !== false;
    });
    // Slice top 10
    echo json_encode(array_values(array_slice($filtered, 0, 10)));
} else {
    echo json_encode($printers);
}
