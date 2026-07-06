<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
echo "Session test: OK<br>";
echo "Session save path: " . session_save_path() . "<br>";
if (function_exists('mysqli_connect')) {
    echo "mysqli: available<br>";
} else {
    echo "mysqli: NOT available<br>";
}
echo "PHP version: " . PHP_VERSION . "<br>";
echo "Memory limit: " . ini_get('memory_limit') . "<br>";
echo "Max execution time: " . ini_get('max_execution_time') . "<br>";

// Test file writing
$testfile = __DIR__ . '/testwrite.txt';
if (file_put_contents($testfile, 'OK')) {
    echo "File write: OK<br>";
    unlink($testfile);
} else {
    echo "File write: FAILED<br>";
}

// Test directory listing
echo "Files in root: " . count(scandir(__DIR__)) . "<br>";
echo "Files in includes: " . (is_dir(__DIR__ . '/includes') ? count(scandir(__DIR__ . '/includes')) : 'not found') . "<br>";
echo "Files in admin: " . (is_dir(__DIR__ . '/admin') ? count(scandir(__DIR__ . '/admin')) : 'not found') . "<br>";
echo "Files in assets: " . (is_dir(__DIR__ . '/assets') ? count(scandir(__DIR__ . '/assets')) : 'not found') . "<br>";