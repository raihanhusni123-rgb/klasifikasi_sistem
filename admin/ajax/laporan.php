<?php

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../lib/database.php';

header('Content-Type: application/json');

$stats    = getDashboardStats();
$evaluasi = getLatestEvaluasi();

$data = [
    'total_dataset' => $stats['total_data'],
    'baik' => countKlasifikasiByLabel('Baik'),
    'cukup_baik' => countKlasifikasiByLabel('Cukup Baik'),
    'kurang_baik' => countKlasifikasiByLabel('Kurang Baik'),
    'accuracy' => $evaluasi ? $evaluasi['accuracy'] : 0,
    'train_data' => $evaluasi ? $evaluasi['train_data'] : 0,
    'test_data' => $evaluasi ? $evaluasi['test_data'] : 0
];

echo json_encode([
    'status' => true,
    'data' => $data
]);
