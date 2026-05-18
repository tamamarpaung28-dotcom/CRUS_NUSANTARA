<?php
$host = "localhost";
$username = "root"; // Sesuaikan jika kamu menggunakan username lain di XAMPP/WAMP
$password = ""; // Kosongkan jika default XAMPP
$database = "nusantara_classic_auto";

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $database);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}
?>