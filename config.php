<?php
// Konfigurasi Koneksi database
$servername = "localhost";
$username = "root"; // Ganti nama username database Anda
$password = ""; // Ganti dengan password database Anda
$dbname = "db_wisata";

// membuat koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// Set karakter set ke UTF-8
$conn->set_charset("utf8");

// Catatan: Pastikan Anda telah membuat tabel 'paket_wisata' di database Anda
// dengan struktur seperti ini:
// CREATE TABLE paket_wisata (
//      id INT(11) AUTO_INCREMENT PRIMARY KEY,
//      nama_paket VARCHAR(255) NOT NULL,
//      deskripsi TEXT NOT NULL,
//      gambar_url VARCHAR(255) NOT NULL,
//      harga DECIMAL(10, 2) NOT NULL
// );
?>
