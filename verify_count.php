<?php
$conn = new mysqli('localhost', 'root', '', 'perpus_db');
$result = $conn->query('SELECT COUNT(*) AS total FROM tbl_buku');
$row = $result->fetch_assoc();
echo $row['total'], PHP_EOL;
$conn->close();
