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

// Query untuk mengambil status tugas saat ini
$query = "SELECT status FROM tasks WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php?error=Tugas tidak ditemukan!");
    exit();
}

$row = mysqli_fetch_assoc($result);
$current_status = $row['status'];

// Tentukan status baru
$new_status = ($current_status == 'pending') ? 'completed' : 'pending';

// Query untuk update status tugas
$update_query = "UPDATE tasks SET status = '$new_status' WHERE id = $id";

if (mysqli_query($conn, $update_query)) {
    // Redirect kembali ke index.php dengan pesan sukses
    $pesan = ($new_status == 'completed') ? 'Tugas ditandai sebagai selesai!' : 'Tugas ditandai sebagai belum selesai!';
    header("Location: index.php?success=$pesan");
    exit();
} else {
    // Redirect kembali ke index.php dengan pesan error
    header("Location: index.php?error=Gagal mengupdate status tugas: " . mysqli_error($conn));
    exit();
}
?>