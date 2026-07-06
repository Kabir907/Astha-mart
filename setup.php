<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Setup</h2>";

// Database config
define('DB_SERVER','sql311.infinityfree.com');
define('DB_USER','if0_42329607');
define('DB_PASS' ,'6KCoo8QTNt');
define('DB_NAME', 'if0_42329607_shopping');

// Connect
$con = mysqli_connect(DB_SERVER,DB_USER,DB_PASS,DB_NAME);
if (mysqli_connect_errno()) {
    die("Connection failed: " . mysqli_connect_error() . "<br>");
}
echo "Connected to database successfully!<br>";

// Read SQL file
$sql_file = __DIR__ . '/setup.sql';
if (!file_exists($sql_file)) {
    die("SQL file not found at: $sql_file<br>");
}
echo "SQL file found: $sql_file<br>";

$sql_content = file_get_contents($sql_file);
if (empty($sql_content)) {
    die("SQL file is empty!<br>");
}

// Use multi_query to handle the full dump (handles semicolons in INSERT values)
if (mysqli_multi_query($con, $sql_content)) {
    do {
        // consume all results
    } while (mysqli_next_result($con));
    echo "Import successful!<br>";
} else {
    echo "Error: " . mysqli_error($con) . "<br>";
}

echo "<br><strong>Import complete!</strong><br>";
echo "<a href='index.php'>Go to Homepage</a> | ";
echo "<a href='admin/index.php'>Go to Admin Panel</a><br>";
echo "<br>Admin login: admin / Test@123<br>";
echo "User login: johndeo@gmail.com / Test@123<br>";

mysqli_close($con);
