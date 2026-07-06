<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
echo "1: session_start OK<br>";
error_reporting(0);
echo "2: error_reporting(0) set<br>";

$files = array("includes/config.php", "includes/header.php", "includes/footer.php", "includes/menu-bar.php");
foreach ($files as $f) {
    echo (file_exists($f) ? "OK: $f<br>" : "MISSING: $f<br>");
}

include("includes/config.php");
if ($con) { echo "3: DB connected<br>"; } else { echo "3: DB not connected<br>"; }

echo "4: Reached end of test<br>";