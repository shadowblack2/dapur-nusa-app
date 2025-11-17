<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "dapur";

$conn = mysqli_connect($host, $user, $pass, $db);
if (mysqli_connect_errno()) {
    die("koneksi gagal". mysqli_connect_error());
} 

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
?>