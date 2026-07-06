<?php
// Try to read PHP error log
$log = ini_get('error_log');
echo "Error log path: " . ($log ?: 'not set') . "<br>";

// Check if we can find error logs
$paths = array('/home/vol7_4/infinityfree.com/if0_42329607/htdocs/error.log', '/home/vol7_4/infinityfree.com/if0_42329607/error.log', '/tmp/php-errors.log', 'error_log', '../error.log');
foreach ($paths as $p) {
    if (file_exists($p)) {
        echo "Found log at: $p<br>";
        echo "Size: " . filesize($p) . "<br>";
        echo "Last lines: <pre>" . htmlspecialchars(substr(file_get_contents($p), -2000)) . "</pre><br>";
    }
}

// Also capture error in current script
set_error_handler(function($level, $message, $file, $line) {
    echo "ERROR: [$level] $message in $file:$line<br>";
});

set_exception_handler(function($e) {
    echo "EXCEPTION: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine() . "<br>";
});

// Now try to include index.php and catch any error
try {
    include 'index.php';
} catch (Throwable $e) {
    echo "CAUGHT: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine() . "<br>";
}