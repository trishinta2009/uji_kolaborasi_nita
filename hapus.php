<?php
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
}

$id = $_GET['id'];

$sql = "DELETE FROM pembayaran_lks WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
} else {
    header("Location: index.php"); // or handle error, but for now redirect
}

mysqli_close($conn);
?>
