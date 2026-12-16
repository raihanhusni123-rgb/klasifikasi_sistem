<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../lib/database.php';

header('Content-Type: application/json');

$evaluasi = getLatestEvaluasi();

if (!$evaluasi) {
    echo json_encode([
        'status' => false,
        'message' => 'Belum ada data evaluasi'
    ]);
    exit;
}

echo json_encode([
    'status' => true,
    'data' => [
        'accuracy' => $evaluasi['accuracy'],
        'train_data' => $evaluasi['train_data'],
        'test_data' => $evaluasi['test_data'],
        'true_positive' => $evaluasi['true_positive'],
        'true_negative' => $evaluasi['true_negative'],
        'false_positive' => $evaluasi['false_positive'],
        'false_negative' => $evaluasi['false_negative'],
        'created_at' => $evaluasi['created_at']
    ]
]);
