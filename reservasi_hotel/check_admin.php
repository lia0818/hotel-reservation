<?php
session_start();

// Cek apakah user sudah login DAN role-nya admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>