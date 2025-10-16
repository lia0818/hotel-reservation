<?php
require_once "config.php";

$password = "admin123";
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

echo "Password: admin123<br>";
echo "Hash: " . $hashedPassword . "<br>";

//  Copy hash yang dihasilkan untuk insert ke database
?>