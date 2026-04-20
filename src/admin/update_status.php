<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit; }

$id = $_GET['id'];
$status = $_GET['status'];

if(!in_array($status, ['Menunggu', 'Diproses', 'Selesai'])) {
  die('Status tidak valid');
}

$query = "UPDATE pesanan SET status = '$status' WHERE id_pesanan = '$id'";

if (mysqli_query($con, $query)) {
    header("Location: index.php");
} else {
    echo "Gagal update status: " . mysqli_error($con);
}
?>