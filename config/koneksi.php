<?php
/**
 * File: config/koneksi.php
 * Fungsi: Mengatur koneksi ke database MySQL
 */

// Definisikan variabel koneksi
$host = "localhost";      // Host database
$username = "root";       // Username MySQL (default XAMPP)
$password = "";           // Password MySQL (default kosong di XAMPP)
$database = "todo_app_db"; // Nama database

// Buat koneksi menggunakan mysqli_connect()
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset supaya mendukung karakter khusus
mysqli_set_charset($conn, "utf8");

?>