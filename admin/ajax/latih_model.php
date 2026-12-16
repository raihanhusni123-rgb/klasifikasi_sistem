
<?php

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../lib/database.php';

header('Content-Type: application/json');

// ==========================================================
// LOKASI PYTHON 3.15
// ==========================================================

$pythonExecutable = 'C:\\Python315\\python.exe';

// ==========================================================
// LOKASI FILE TRAINING
// ==========================================================

$pythonFile = realpath(
    __DIR__ . '/../python/train_model.py'
);

// ==========================================================
// CEK PYTHON
// ==========================================================

if (!file_exists($pythonExecutable)) {

    echo json_encode([
        'status' => false,
        'message' => 'Python 3.15 tidak ditemukan.',
        'output' => $pythonExecutable
    ]);

    exit;
}

// ==========================================================
// CEK FILE TRAINING
// ==========================================================

if (!$pythonFile || !file_exists($pythonFile)) {

    echo json_encode([
        'status' => false,
        'message' => 'File train_model.py tidak ditemukan.',
        'output' => ''
    ]);

    exit;
}

// ==========================================================
// JALANKAN TRAINING
// ==========================================================

$command =
    '"' . $pythonExecutable . '" "' .
    $pythonFile . '" 2>&1';

$output = [];
$returnCode = 0;
$testCommand = '"' . $pythonExecutable .
    '" -c "import mysql.connector; print(\'MYSQL_OK\')" 2>&1';

$testOutput = [];

$testCode = 0;

exec($testCommand, $testOutput, $testCode);

if ($testCode !== 0) {

    echo json_encode([
        'status' => false,
        'message' => 'MySQL Connector tidak terdeteksi oleh PHP.',
        'output' => implode("\n", $testOutput)
    ]);

    exit;
}
exec($command, $output, $returnCode);

// ==========================================================
// GABUNGKAN OUTPUT
// ==========================================================

$outputText = implode("\n", $output);

// ==========================================================
// SIMPAN LOG TRAINING
// ==========================================================

$logFile = __DIR__ . '/../training_log.txt';

file_put_contents(
    $logFile,
    $outputText
);

// ==========================================================
// CEK HASIL
// ==========================================================

if ($returnCode !== 0) {

    echo json_encode([
        'status' => false,
        'message' => 'Proses training Random Forest gagal.',
        'output' => $outputText
    ]);

    exit;
}

// ==========================================================
// BERHASIL
// ==========================================================

echo json_encode([
    'status' => true,
    'message' => 'Proses training Random Forest berhasil.',
    'output' => $outputText
]);

