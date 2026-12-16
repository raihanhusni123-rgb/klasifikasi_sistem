<?php

header('Content-Type: application/json');

$pythonFile = realpath(__DIR__ . '/../python/detail_training.py');

if (!$pythonFile || !file_exists($pythonFile)) {
    echo json_encode([
        'status' => false,
        'message' => 'File detail_training.py tidak ditemukan.'
    ]);
    exit;
}

/*
 * Jalankan Python untuk membaca model
 */
$command = 'python "' . $pythonFile . '" 2>&1';

$output = [];
$returnCode = 0;

exec($command, $output, $returnCode);

/*
 * Jika perintah python gagal,
 * coba menggunakan py
 */
if ($returnCode !== 0) {

    $output = [];
    $returnCode = 0;

    $command = 'py "' . $pythonFile . '" 2>&1';

    exec($command, $output, $returnCode);
}

$outputText = implode("\n", $output);

if ($returnCode !== 0) {

    echo json_encode([
        'status' => false,
        'message' => 'Gagal menjalankan detail_training.py.',
        'output' => $outputText
    ]);

    exit;
}

/*
 * Output Python berupa JSON.
 * Decode terlebih dahulu untuk memastikan valid.
 */
$data = json_decode($outputText, true);

if ($data === null) {

    echo json_encode([
        'status' => false,
        'message' => 'Output detail_training.py bukan JSON yang valid.',
        'output' => $outputText
    ]);

    exit;
}

/*
 * Kirim kembali JSON hasil Python
 */
echo json_encode($data, JSON_UNESCAPED_UNICODE);