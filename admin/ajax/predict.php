<?php

$output = shell_exec(
    'python "../python/predict.py" 2>&1'
);

echo json_encode([
    'status' => true,
    'output' => $output
]);