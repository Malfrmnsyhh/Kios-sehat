<?php
session_start();
include '../koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($con, "SELECT * FROM admin WHERE username='$username' AND password='$password'");

$cek = mysqli_num_rows($query);

if ($cek > 0) {
    $data = mysqli_fetch_assoc($query);
    
    $_SESSION['admin_id'] = $data['id_admin'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['admin_logged_in'] = true;
    
    header("Location: index.php");
} else {
    header("Location: login.php?pesan=gagal");
}
?>