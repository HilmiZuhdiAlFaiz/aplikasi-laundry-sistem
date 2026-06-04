<?php
// Koneksi ke database
$host = 'localhost'; // Server MySQL
$db = 'laundry_system'; // Nama database
$user = 'root'; // Username untuk XAMPP (default)
$pass = ''; // Password untuk XAMPP (default kosong)

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Mengecek apakah koneksi berhasil
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
