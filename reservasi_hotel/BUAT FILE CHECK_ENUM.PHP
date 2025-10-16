<?php
require_once "config.php";

$database = new Database();
$conn = $database->getConnection();

// Cek struktur tabel rooms
$result = $conn->query("DESCRIBE rooms");
echo "<h3>Struktur Tabel rooms:</h3>";
while ($row = $result->fetch_assoc()) {
    echo "Field: " . $row['Field'] . " | Type: " . $row['Type'] . "<br>";
}

// Cek data sample di rooms
$result = $conn->query("SELECT * FROM rooms LIMIT 1");
echo "<h3>Data sample di rooms:</h3>";
if ($row = $result->fetch_assoc()) {
    print_r($row);
}
?>