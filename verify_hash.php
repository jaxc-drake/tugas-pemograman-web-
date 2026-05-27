<?php
$conn = new mysqli('localhost', 'root', '', 'perpus_db');
$result = $conn->query("SELECT id_buku, sha1(id_buku) AS hash FROM tbl_buku LIMIT 1");
while ($row = $result->fetch_assoc()) {
    echo $row['id_buku'], ' ', $row['hash'], PHP_EOL;
}
$conn->close();
