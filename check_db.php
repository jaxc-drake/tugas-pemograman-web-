<?php
// Load CodeIgniter environment
require_once __DIR__ . '/vendor/autoload.php';

// Create a database connection
$db = mysqli_connect('localhost', 'root', '', 'perpus_db');

if (!$db) {
    die('Connection failed: ' . mysqli_connect_error());
}

// Check tbl_kategori columns
echo "===== TBL_KATEGORI COLUMNS =====\n";
$result = mysqli_query($db, "SHOW COLUMNS FROM tbl_kategori");
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . ' - ' . $row['Type'] . ' - ' . $row['Key'] . "\n";
}

echo "\n===== TBL_BUKU COLUMNS =====\n";
$result = mysqli_query($db, "SHOW COLUMNS FROM tbl_buku");
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . ' - ' . $row['Type'] . ' - ' . $row['Key'] . "\n";
}

echo "\n===== TBL_RAK COLUMNS =====\n";
$result = mysqli_query($db, "SHOW COLUMNS FROM tbl_rak");
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . ' - ' . $row['Type'] . ' - ' . $row['Key'] . "\n";
}

mysqli_close($db);
?>
