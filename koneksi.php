<?php
$host = "localhost";
$user = "root"; // Default root
$pass = "";     // Kosongkan jika default Laragon
$db   = "db_fotokopi";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>