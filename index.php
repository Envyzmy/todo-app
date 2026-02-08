<?php
// Include file koneksi database
include 'config/koneksi.php';
?>

<?php
// Include header
include 'includes/header.php';
?>

<style>
.grid-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: auto auto;
    gap: 15px;
    grid-template-areas:
        "tambah-tugas tugas-selesai"
        "daftar-tugas daftar-tugas";
    margin: 0 15px; /* Padding kiri dan kanan */
    padding: 0;
}

.card-tambah {
    grid-area: tambah-tugas;
}

.card-selesai {
    grid-area: tugas-selesai;
}

.card-daftar {
    grid-area: daftar-tugas;
}
</style>

<?php
// Tampilkan pesan sukses atau error jika ada
if (isset($_GET['success'])) {
    echo '<div class="alert alert-success mx-3">' . $_GET['success'] . '</div>';
} elseif (isset($_GET['error'])) {
    echo '<div class="alert alert-danger mx-3">' . $_GET['error'] . '</div>';
}
?>

<div class="grid-container">
    <div class="card card-tambah">
        <div class="card-header">
            <h5>Tambah Tugas Baru</h5>
        </div>
        <div class="card-body">
            <form action="proses_tambah.php" method="post">
                <div class="form-group">
                    <label for="task_name">Nama Tugas:</label>
                    <input type="text" class="form-control" id="task_name" name="task_name" placeholder="Masukkan nama tugas..." required>
                </div>
                <button type="submit" class="btn btn-primary">Tambah Tugas</button>
            </form>
        </div>
    </div>

    <div class="card card-selesai">
        <div class="card-header">
            <h5>Daftar Tugas Selesai</h5>
        </div>
        <div class="card-body">
            <?php
            // Query untuk mengambil tugas yang sudah selesai
            $query_completed = "SELECT * FROM tasks WHERE status = 'completed' ORDER BY created_at DESC";
            $result_completed = mysqli_query($conn, $query_completed);

            // Cek apakah ada tugas completed
            if (mysqli_num_rows($result_completed) > 0) {
                echo '<div class="list-group">';

                // Loop untuk menampilkan setiap tugas completed
                while ($row = mysqli_fetch_assoc($result_completed)) {
                    echo '<div class="list-group-item list-group-item-success">';
                    echo '<div class="d-flex w-100 justify-content-between">';
                    echo '<h6 class="mb-1">' . htmlspecialchars($row['task_name']) . '</h6>';
                    echo '<small>(Selesai)</small>';
                    echo '</div>';

                    // Tombol untuk update status dan hapus
                    echo '<a href="proses_update.php?id=' . $row['id'] . '" class="btn btn-sm btn-warning mr-2">Belum Selesai</a>';
                    echo '<a href="proses_hapus.php?id=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin ingin menghapus tugas ini?\')">Hapus</a>';

                    echo '</div>';
                }

                echo '</div>';
            } else {
                echo '<p class="text-muted">Tidak ada tugas yang selesai</p>';
            }
            ?>
        </div>
    </div>

    <div class="card card-daftar">
        <div class="card-header">
            <h5>Daftar Semua Tugas</h5>
        </div>
        <div class="card-body">
            <?php
            // Query untuk mengambil semua tugas dari database
            $query = "SELECT * FROM tasks ORDER BY created_at DESC";
            $result = mysqli_query($conn, $query);

            // Cek apakah ada tugas
            if (mysqli_num_rows($result) > 0) {
                echo '<div class="list-group">';

                // Loop untuk menampilkan setiap tugas
                while ($row = mysqli_fetch_assoc($result)) {
                    $status_class = $row['status'] == 'completed' ? 'list-group-item-success' : '';
                    $status_text = $row['status'] == 'completed' ? 'Selesai' : 'Belum Selesai';

                    echo '<div class="list-group-item ' . $status_class . '">';
                    echo '<div class="d-flex w-100 justify-content-between">';
                    echo '<h6 class="mb-1">' . htmlspecialchars($row['task_name']) . '</h6>';
                    echo '<small>(' . $status_text . ')</small>';
                    echo '</div>';

                    // Tombol untuk update status dan hapus
                    if ($row['status'] != 'completed') {
                        echo '<a href="proses_update.php?id=' . $row['id'] . '" class="btn btn-sm btn-success mr-2">Selesai</a>';
                    } else {
                        echo '<a href="proses_update.php?id=' . $row['id'] . '" class="btn btn-sm btn-warning mr-2">Belum Selesai</a>';
                    }
                    echo '<a href="proses_hapus.php?id=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin ingin menghapus tugas ini?\')">Hapus</a>';

                    echo '</div>';
                }

                echo '</div>';
            } else {
                echo '<p class="text-muted">Belum ada tugas. Tambahkan tugas baru!</p>';
            }
            ?>
        </div>
    </div>
</div>

<?php
// Include footer
include 'includes/footer.php';
?>