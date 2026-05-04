<?php
$host = "localhost";
$user = "root"; // Sesuaikan dengan user mysql kamu
$pass = "";     // Sesuaikan dengan password mysql kamu
$db   = "db_kampus";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>