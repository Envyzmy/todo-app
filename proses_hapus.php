<?php
// Include file koneksi database
include 'config/koneksi.php';

// Ambil ID tugas dari URL
$id = $_GET['id'];

// Validasi ID
if (!is_numeric($id)) {
    header("Location: index.php?error=ID tugas tidak valid!");
    exit();
}

// Query untuk menghapus tugas
$query = "DELETE FROM tasks WHERE id = $id";

if (mysqli_query($conn, $query)) {
    // Redirect kembali ke index.php dengan pesan sukses
    header("Location: index.php?success=Tugas berhasil dihapus!");
    exit();
} else {
    // Redirect kembali ke index.php dengan pesan error
    header("Location: index.php?error=Gagal menghapus tugas: " . mysqli_error($conn));
    exit();
}
?>