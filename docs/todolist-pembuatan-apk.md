# To-Do List Pembuatan Aplikasi To-Do List

## Detail Checklist Pembuatan Aplikasi

### Phase 1: Persiapan & Setup
- [x] Buat struktur folder dan file dasar
- [x] **Buat database dan tabel tugas**
  - [x] Buat database MySQL bernama `todo_app_db`
  - [x] Buat tabel `tasks` dengan kolom:
    - `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
    - `task_name` (VARCHAR(255), NOT NULL)
    - `status` (ENUM('pending', 'completed'), DEFAULT 'pending')
    - `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
  - [x] Test koneksi ke database
- [x] **Buat file koneksi database (config/koneksi.php)**
  - [x] Definisikan variabel koneksi (host, username, password, database)
  - [x] Buat koneksi menggunakan mysqli_connect()
  - [x] Tambahkan error handling jika koneksi gagal
  - [x] Test koneksi dengan query sederhana

### Phase 2: Frontend Dasar
- [x] **Buat header dan footer (includes/header.php & includes/footer.php)**
  - [x] Buat struktur HTML dasar
  - [x] Tambahkan link ke Bootstrap CSS
  - [x] Tambahkan header dengan judul aplikasi (warna kuning)
  - [x] Buat footer dengan informasi aplikasi
- [x] **Buat halaman utama (index.php) - tampilan kosong dulu**
  - [x] Include header.php
  - [x] Buat container utama
  - [x] Tambahkan judul halaman
  - [x] Include footer.php
- [x] **Tambahkan Bootstrap CSS ke halaman**
  - [x] Link ke bootstrap.min.css dari folder bootstrap-4.4.1-dist
  - [x] Tambahkan custom CSS dasar

### Phase 3: Backend CRUD
- [x] **Implementasi fitur menambah tugas (proses_tambah.php)**
  - [x] Buat form input tugas di index.php
  - [x] Validasi input (cek apakah task_name tidak kosong)
  - [x] Insert data ke tabel tasks
  - [x] Redirect kembali ke index.php setelah sukses
  - [x] Tampilkan pesan error jika gagal
- [x] **Implementasi fitur menampilkan tugas (index.php)**
  - [x] Query semua data dari tabel tasks
  - [x] Tampilkan dalam bentuk list
  - [x] Beri styling berbeda untuk tugas yang selesai dan belum
  - [x] Tambahkan tombol untuk update status dan hapus
- [x] **Implementasi fitur update status tugas (proses_update.php)**
  - [x] Terima ID tugas dari parameter GET/POST
  - [x] Update status tugas (pending/completed)
  - [x] Redirect kembali ke index.php
  - [x] Tampilkan pesan error jika gagal
- [x] **Implementasi fitur hapus tugas (proses_hapus.php)**
  - [x] Terima ID tugas dari parameter GET/POST
  - [x] Hapus tugas dari tabel tasks
  - [x] Redirect kembali ke index.php
  - [x] Tampilkan pesan error jika gagal

### Phase 4: Styling & Interaksi
- [x] **Tambahkan CSS custom (assets/css/style.css)**
  - [x] Styling untuk form input
  - [x] Styling untuk daftar tugas
  - [x] Styling untuk status tugas (completed/pending)
  - [x] Responsive design
- [x] **Tambahkan JavaScript interaktif (assets/js/script.js)**
  - [x] Konfirmasi sebelum hapus tugas
  - [x] Efek toggle untuk status tugas
  - [x] Validasi form sebelum submit
- [x] **Buat tampilan responsif**
  - [x] Test di berbagai ukuran layar
  - [x] Pastikan mobile-friendly

### Phase 5: Testing & Validasi
- [ ] **Test fitur tambah tugas**
  - [ ] Input tugas normal
  - [ ] Input tugas kosong (harus error)
  - [ ] Input tugas sangat panjang
- [ ] **Test fitur tampilkan tugas**
  - [ ] Tampilkan tugas kosong
  - [ ] Tampilkan banyak tugas
  - [ ] Tampilkan tugas dengan status berbeda
- [ ] **Test fitur update status tugas**
  - [ ] Update status dari pending ke completed
  - [ ] Update status dari completed ke pending
  - [ ] Test dengan ID tugas yang tidak valid
- [ ] **Test fitur hapus tugas**
  - [ ] Hapus tugas normal
  - [ ] Hapus tugas yang tidak ada
  - [ ] Konfirmasi sebelum hapus
- [ ] **Validasi input form**
  - [ ] Cek input kosong
  - [ ] Cek karakter aneh
  - [ ] Sanitasi input
- [ ] **Handle error dengan baik**
  - [ ] Tampilkan pesan error yang jelas
  - [ ] Logging error (opsional)

### Phase 6: Finalisasi
- [ ] **Bersihkan kode**
  - [ ] Hapus komentar sementara
  - [ ] Hapus kode yang tidak terpakai
  - [ ] Format ulang indentasi
- [ ] **Tambahkan komentar**
  - [ ] Komentar penting di setiap file
  - [ ] Jelaskan fungsi utama
- [ ] **Dokumentasi singkat**
  - [ ] Cara instalasi
  - [ ] Cara penggunaan
- [ ] **Uji coba keseluruhan aplikasi**
  - [ ] Test semua fitur berjalan lancar
  - [ ] Test di browser berbeda
  - [ ] Pastikan tidak ada error