/*
 * File: assets/js/script.js
 * Fungsi: JavaScript interaktif untuk aplikasi To-Do List
 */

// Fungsi konfirmasi sebelum hapus tugas
function confirmDelete(taskName) {
    return confirm('Yakin ingin menghapus tugas "' + taskName + '"?');
}

// Fungsi validasi form sebelum submit
function validateForm() {
    const taskInput = document.getElementById('task_name');
    
    if (taskInput.value.trim() === '') {
        alert('Nama tugas tidak boleh kosong!');
        taskInput.focus();
        return false;
    }
    
    return true;
}

// Tambahkan event listener ke form tambah tugas
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form[action="proses_tambah.php"]');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault(); // Batalkan submit jika validasi gagal
            }
        });
    }
});

// Fungsi untuk menambahkan efek visual saat tombol ditekan
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.btn');
    
    buttons.forEach(function(button) {
        button.addEventListener('click', function() {
            // Tambahkan efek sederhana saat tombol ditekan
            this.classList.add('active');
            
            // Hapus kelas setelah 100ms
            setTimeout(() => {
                this.classList.remove('active');
            }, 100);
        });
    });
});