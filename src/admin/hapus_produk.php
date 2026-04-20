<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit; }

$id = $_GET['id'];

$data = mysqli_query($con, "SELECT gambar FROM produk WHERE id_produk = '$id'");
$produk = mysqli_fetch_assoc($data);
$file_gambar = "../" . $produk['gambar'];

if (file_exists($file_gambar)) {
    unlink($file_gambar);
}

$query = "DELETE FROM produk WHERE id_produk = '$id'";

if (mysqli_query($con, $query)) {
    header("Location: produk_admin.php");
} else {
    echo "Gagal hapus produk: " . mysqli_error($con);
}
?>