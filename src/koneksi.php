<?php 
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "db";
$user = "root";
$pass = "root";
$db   = "db_kios_sehat";

$con = new mysqli($host, $user, $pass, $db);

if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}

$con->set_charset("utf8mb4");
?>