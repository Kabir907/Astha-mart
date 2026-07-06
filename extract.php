<?php
function extractTarGz($file, $dest) {
    if (class_exists('PharData')) {
        $phar = new PharData($file);
        $phar->extractTo($dest);
        return true;
    }
    // Fallback: try shell
    $cmd = "tar -xzf " . escapeshellarg($file) . " -C " . escapeshellarg($dest);
    $output = shell_exec($cmd);
    return $output === null;
}

$file = __DIR__ . '/shopping.tar.gz';
$dest = __DIR__;

if (file_exists($file)) {
    if (extractTarGz($file, $dest)) {
        echo "Extraction successful!<br>";
        // Move files from shopping/ to root
        if (is_dir($dest . '/shopping')) {
            foreach (scandir($dest . '/shopping') as $item) {
                if ($item != '.' && $item != '..') {
                    rename($dest . '/shopping/' . $item, $dest . '/' . $item);
                }
            }
            rmdir($dest . '/shopping');
        }
        unlink($file);
        echo "All files extracted and organized!<br>";
        echo "<a href='/'>Go to site</a>";
    } else {
        echo "Extraction failed. Try manual extraction.";
    }
} else {
    echo "Archive not found.";
}
