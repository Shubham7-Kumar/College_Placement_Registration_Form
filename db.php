<?php
// Replace these four values with the details shown in InfinityFree's MySQL Databases page.
$dbHost = 'sqlXXX.infinityfree.com';
$dbName = 'if0_XXXXXXX_placement';
$dbUser = 'if0_XXXXXXX';
$dbPassword = 'YOUR_HOSTING_PASSWORD';

$conn = new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
if ($conn->connect_error) {
    die('Database connection failed. Check the settings in db.php.');
}
$conn->set_charset('utf8mb4');
?>
