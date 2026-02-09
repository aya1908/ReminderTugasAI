<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "remind_me";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  die("Koneksi gagal");
}
?>
