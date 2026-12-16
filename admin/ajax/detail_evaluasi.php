<?php

header('Content-Type: application/json; charset=utf-8');

$python = 'python';
$script = __DIR__ . '/../python/detail_evaluasi.py';

if (!file_exists($script)) {
    echo json_encode([
        'status' => false,
        'message' => 'File detail_evaluasi.py tidak ditemukan.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$command = $python . ' ' . escapeshellarg($script) . ' 2>&1';

$output = [];
$returnCode = 0;

exec($command, $output, $returnCode);

$result = implode("\n", $output);

if ($returnCode !== 0) {
    echo json_encode([
        'status' => false,
        'message' => 'Gagal menjalankan detail evaluasi.',
        'error' => $result
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

$data = json_decode($result, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        'status' => false,
        'message' => 'Output dari Python bukan JSON yang valid.',
        'error' => $result
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

echo json_encode(
    $data,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);