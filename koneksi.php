<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'ujikolaborasinita';

// Membuat koneksi
$conn = mysqli_connect($host, $user, $password, $dbname);

// Periksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
