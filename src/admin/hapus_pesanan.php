<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$id_pesanan = $_GET['id'];

$query = "DELETE FROM pesanan WHERE id_pesanan = '$id_pesanan'";

if (mysqli_query($con, $query)) {
    header("Location: index.php");
} else {
    echo "Gagal menghapus pesanan: " . mysqli_error($con);
}
?>