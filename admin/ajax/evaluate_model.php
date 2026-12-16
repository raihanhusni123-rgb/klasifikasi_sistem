<?php

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../lib/database.php';

header('Content-Type: application/json; charset=utf-8');

$pythonFile = realpath(
    __DIR__ . '/../python/evaluate_model.py'
);

if (!$pythonFile || !file_exists($pythonFile)) {

    echo json_encode([
        'status' => false,
        'message' => 'File evaluate_model.py tidak ditemukan.',
        'output' => ''
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| Jalankan Python
|--------------------------------------------------------------------------
*/

$command =
    'python "' .
    $pythonFile .
    '" 2>&1';

$output = [];

$returnCode = 0;

exec(
    $command,
    $output,
    $returnCode
);


/*
|--------------------------------------------------------------------------
| Jika python gagal, coba py
|--------------------------------------------------------------------------
*/

if ($returnCode !== 0) {

    $output = [];

    $returnCode = 0;

    $command =
        'py "' .
        $pythonFile .
        '" 2>&1';

    exec(
        $command,
        $output,
        $returnCode
    );

}


/*
|--------------------------------------------------------------------------
| Gabungkan output
|--------------------------------------------------------------------------
*/

$outputText =
    implode(
        "\n",
        $output
    );


/*
|--------------------------------------------------------------------------
| Simpan log
|--------------------------------------------------------------------------
*/

$logFile =
    __DIR__ .
    '/../evaluation_log.txt';

file_put_contents(
    $logFile,
    $outputText,
    LOCK_EX
);


/*
|--------------------------------------------------------------------------
| RESPONSE
|--------------------------------------------------------------------------
*/

if ($returnCode !== 0) {

    echo json_encode([
        'status' => false,
        'message' =>
            'Proses evaluasi model gagal. ' .
            'Lihat output Python untuk mengetahui penyebabnya.',
        'output' => $outputText,
        'return_code' => $returnCode
    ]);

    exit;
}


echo json_encode([
    'status' => true,
    'message' =>
        'Proses evaluasi model berhasil.',
    'output' => $outputText,
    'return_code' => $returnCode
]);

exit;