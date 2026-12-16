
<?php

echo "<h3>TES PYTHON DARI PHP XAMPP</h3>";

$python = "C:\\Users\\User\\AppData\\Local\\Programs\\Python\\Python311\\python.exe";

$command = "\"$python\" --version 2>&1";

$output = shell_exec($command);

echo "<pre>";
var_dump($output);
echo "</pre>";

echo "<hr>";

echo "Proc Open tersedia: ";

var_dump(function_exists("proc_open"));

echo "<hr>";

echo "Shell Exec tersedia: ";

var_dump(function_exists("shell_exec"));

?>
