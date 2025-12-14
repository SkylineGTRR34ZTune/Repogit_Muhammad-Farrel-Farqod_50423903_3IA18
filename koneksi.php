<?php
$host = "localhost";
$user = "root";
$pass = ""; // Ganti jika pakai password database
$db   = "db_game_storage";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>