
<?php

$python = "C:\\Users\\User\\AppData\\Local\\Programs\\Python\\Python311\\python.exe";

$script = "C:\\xampp\\htdocs\\ojek_mahasiswa\\admin\\python\\predict_model.py";

echo "<h3>DIAGNOSTIK PYTHON</h3>";

echo "1. Python ditemukan: ";
var_dump(file_exists($python));

echo "<br>2. File predict_model.py ditemukan: ";
var_dump(file_exists($script));

echo "<br><br>3. Tes proc_open:<br>";

$command = "\"$python\" --version";

$process = proc_open(
    $command,
    [
        0 => ["pipe", "r"],
        1 => ["pipe", "w"],
        2 => ["pipe", "w"]
    ],
    $pipes
);

if (!is_resource($process)) {

    echo "PROC_OPEN GAGAL";

    echo "<pre>";
    var_dump(error_get_last());
    echo "</pre>";

} else {

    fclose($pipes[0]);

    $output = stream_get_contents($pipes[1]);
    $error = stream_get_contents($pipes[2]);

    fclose($pipes[1]);
    fclose($pipes[2]);

    $exit = proc_close($process);

    echo "PROC_OPEN BERHASIL";
    echo "<pre>";
    echo "Output: " . htmlspecialchars($output);
    echo "\nError: " . htmlspecialchars($error);
    echo "\nExit Code: " . $exit;
    echo "</pre>";

}

?>
