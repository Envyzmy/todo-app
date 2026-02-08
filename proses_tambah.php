<?php
// Include file koneksi database
include 'config/koneksi.php';

// Cek apakah form telah disubmit
if ($_POST) {
    // Ambil data dari form
    $task_name = $_POST['task_name'];
    
    // Validasi input
    if (empty($task_name)) {
        // Redirect kembali ke index.php dengan pesan error
        header("Location: index.php?error=Nama tugas tidak boleh kosong!");
        exit();
    }
    
    // Sanitasi input
    $task_name = htmlspecialchars($task_name);
    
    // Query untuk insert data ke database
    $query = "INSERT INTO tasks (task_name) VALUES ('$task_name')";
    
    // Eksekusi query
    if (mysqli_query($conn, $query)) {
        // Redirect kembali ke index.php dengan pesan sukses
        header("Location: index.php?success=Tugas berhasil ditambahkan!");
        exit();
    } else {
        // Redirect kembali ke index.php dengan pesan error
        header("Location: index.php?error=Gagal menambahkan tugas: " . mysqli_error($conn));
        exit();
    }
} else {
    // Jika tidak ada data POST, redirect ke index.php
    header("Location: index.php");
    exit();
}
?>