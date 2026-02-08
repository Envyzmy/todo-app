# 📘 Dokumentasi Git & GitHub - Project To-Do List

## 🔧 Untuk keperluan catatan personal saya sendiri, fungsi file ini bukan untuk AI agent.

### Konfigurasi Identitas
```bash
# Set nama user
git config --global user.name "Envyzmy"

# Set email user
git config --global user.email "zecyagt@gmail.com"

# Cek konfigurasi
git config --global --list
```

**Penjelasan:** Identitas ini bakal muncul di setiap commit yang kamu buat.

---

## 🚀 MEMULAI PROJECT BARU

### Inisialisasi Git di Project
```bash
# Bikin folder jadi git repository
git init
```

**Penjelasan:** Membuat folder `.git` yang menyimpan semua tracking perubahan.

### Connect ke GitHub
```bash
# Tambahkan remote repository
git remote add origin https://github.com/username/nama-repo.git

# Cek remote yang terhubung
git remote -v

# Ganti nama remote (opsional)
git remote rename origin nama-baru

# Hapus remote
git remote remove origin
```

**Contoh Penggunaan:**
```bash
git remote add origin https://github.com/johndoe/todo-list-app.git
```

---

## 📝 OPERASI SEHARI-HARI

### Cek Status
```bash
# Lihat status file (modified, untracked, staged)
git status

# Lihat status singkat
git status -s
```

**Penjelasan:** Menampilkan file mana yang berubah, belum di-track, atau siap di-commit.

### Menambahkan File (Staging)
```bash
# Tambah semua file
git add .

# Tambah file tertentu
git add nama-file.txt

# Tambah semua file dengan ekstensi tertentu
git add *.php

# Tambah folder tertentu
git add folder/
```

**Contoh Penggunaan:**
```bash
# Setelah edit file config.php dan index.php
git add config.php index.php
```

### Commit Perubahan
```bash
# Commit dengan pesan
git commit -m "pesan commit"

# Commit dengan deskripsi panjang
git commit -m "Judul commit" -m "Deskripsi detail perubahan"

# Edit commit terakhir (sebelum push)
git commit --amend -m "pesan baru"
```

**Contoh Penggunaan:**
```bash
git commit -m "Tambah fitur menambah tugas"
git commit -m "Fix bug menandai tugas selesai" -m "Bug terjadi saat tugas tidak ditemukan"
```

---

## 🌐 SINKRONISASI DENGAN GITHUB

### Push (Upload ke GitHub)
```bash
# Push pertama kali
git push -u origin main

# Push setelahnya (udah set upstream)
git push

# Push branch tertentu
git push origin nama-branch

# Push semua branch
git push --all

# Push dengan force (HATI-HATI!)
git push -f
```

**Contoh Penggunaan:**
```bash
# Workflow normal
git add .
git commit -m "Update database todo list"
git push
```

### Pull (Download dari GitHub)
```bash
# Pull dari branch main
git pull origin main

# Pull dari branch saat ini
git pull

# Pull dengan rebase
git pull --rebase
```

**Penjelasan:** Mengambil perubahan terbaru dari GitHub ke local.

### Fetch (Cek Update Tanpa Merge)
```bash
# Cek update dari remote
git fetch

# Fetch dari remote tertentu
git fetch origin
```

**Penjelasan:** Cek ada update atau ngga tanpa langsung merge ke code lokal.

---

## 🌿 BRANCH (Cabang Development)

### Manajemen Branch
```bash
# Lihat semua branch
git branch

# Lihat branch termasuk remote
git branch -a

# Bikin branch baru
git branch nama-branch

# Pindah ke branch lain
git checkout nama-branch

# Bikin branch baru sekaligus pindah
git checkout -b nama-branch

# Ganti nama branch
git branch -m nama-lama nama-baru

# Hapus branch
git branch -d nama-branch

# Hapus branch paksa
git branch -D nama-branch
```

**Contoh Penggunaan:**
```bash
# Bikin fitur baru
git checkout -b fitur-edit-tugas

# Setelah selesai development
git checkout main
git merge fitur-edit-tugas
git branch -d fitur-edit-tugas
```

### Merge Branch
```bash
# Merge branch lain ke branch saat ini
git merge nama-branch

# Merge tanpa fast-forward
git merge --no-ff nama-branch

# Batalkan merge (jika konflik)
git merge --abort
```

**Contoh Workflow:**
```bash
# Di branch fitur-hapus-tugas
git add .
git commit -m "Selesai fitur hapus tugas"

# Pindah ke main
git checkout main

# Merge fitur ke main
git merge fitur-hapus-tugas
git push
```

---

## 📜 HISTORY & LOG

### Melihat Riwayat Commit
```bash
# Lihat history commit
git log

# Log singkat (satu baris per commit)
git log --oneline

# Log dengan graph
git log --graph --oneline --all

# Log 5 commit terakhir
git log -5

# Log file tertentu
git log nama-file.txt

# Log dengan detail perubahan
git log -p
```

**Contoh Penggunaan:**
```bash
git log --oneline --graph -10
```

### Melihat Perubahan
```bash
# Lihat perubahan yang belum di-stage
git diff

# Lihat perubahan yang sudah di-stage
git diff --staged

# Lihat perubahan file tertentu
git diff nama-file.txt

# Bandingkan 2 commit
git diff commit1 commit2

# Bandingkan 2 branch
git diff branch1 branch2
```

---

## ⏮️ UNDO & ROLLBACK

### Batalkan Perubahan
```bash
# Batalkan perubahan file yang belum di-stage
git checkout -- nama-file.txt

# Batalkan semua perubahan yang belum di-stage
git checkout -- .

# Unstage file (batalkan git add)
git reset nama-file.txt

# Unstage semua file
git reset
```

### Reset Commit
```bash
# Reset ke commit tertentu (hapus commit setelahnya)
git reset --hard commit-hash

# Reset tapi keep perubahan di working directory
git reset --soft commit-hash

# Reset ke commit sebelumnya
git reset --hard HEAD~1

# Reset 3 commit kebelakang
git reset --hard HEAD~3
```

**⚠️ HATI-HATI:** `--hard` akan menghapus semua perubahan!

### Revert Commit
```bash
# Bikin commit baru yang membatalkan commit tertentu
git revert commit-hash

# Revert tanpa auto commit
git revert --no-commit commit-hash
```

**Penjelasan:** Lebih aman dari reset karena tidak menghapus history.

---

## 📂 CLONE & FORK

### Clone Repository
```bash
# Clone repo dari GitHub
git clone https://github.com/username/repo.git

# Clone ke folder tertentu
git clone https://github.com/username/repo.git nama-folder

# Clone branch tertentu
git clone -b nama-branch https://github.com/username/repo.git
```

**Contoh Penggunaan:**
```bash
git clone https://github.com/johndoe/todo-list-app.git
cd todo-list-app
```

---

## 🏷️ TAG (Versi Release)

### Manajemen Tag
```bash
# Bikin tag
git tag v1.0.0

# Bikin tag dengan pesan
git tag -a v1.0.0 -m "Release version 1.0"

# Lihat semua tag
git tag

# Push tag ke GitHub
git push origin v1.0.0

# Push semua tag
git push --tags

# Hapus tag local
git tag -d v1.0.0

# Hapus tag di remote
git push origin :refs/tags/v1.0.0
```

**Contoh Penggunaan:**
```bash
git tag -a v1.0.0 -m "Release pertama sistem todo list"
git push --tags
```

---

## 🔍 UTILITAS LAINNYA

### Stash (Simpan Sementara)
```bash
# Simpan perubahan sementara
git stash

# Simpan dengan pesan
git stash save "pesan"

# Lihat daftar stash
git stash list

# Apply stash terakhir
git stash apply

# Apply stash tertentu
git stash apply stash@{0}

# Apply dan hapus dari stash
git stash pop

# Hapus stash
git stash drop stash@{0}

# Hapus semua stash
git stash clear
```

**Contoh Penggunaan:**
```bash
# Lagi coding tiba-tiba disuruh fix bug urgent
git stash save "WIP fitur laporan"
git checkout main
# Fix bug...
git checkout fitur-laporan
git stash pop
```

### Cek Koneksi & Info
```bash
# Cek remote
git remote -v

# Test koneksi ke GitHub
git ls-remote

# Info lengkap remote
git remote show origin

# Lihat user yang dikonfigurasi
git config user.name
git config user.email
```

---

## 📋 WORKFLOW STANDAR

### Daily Workflow
```bash
# 1. Pull update terbaru
git pull

# 2. Coding...

# 3. Cek perubahan
git status

# 4. Add file
git add .

# 5. Commit
git commit -m "deskripsi perubahan"

# 6. Push
git push
```

### Feature Branch Workflow
```bash
# 1. Bikin branch fitur baru
git checkout -b fitur-manage-task

# 2. Coding di branch fitur...

# 3. Commit di branch fitur
git add .
git commit -m "Tambah fitur menandai tugas selesai"

# 4. Pindah ke main
git checkout main

# 5. Pull update terbaru
git pull

# 6. Merge fitur ke main
git merge fitur-manage-task

# 7. Push
git push

# 8. Hapus branch fitur (opsional)
git branch -d fitur-manage-task
```

---

## 🚨 TROUBLESHOOTING

### Conflict Resolution
```bash
# Saat merge/pull ada conflict:

# 1. Cek file yang conflict
git status

# 2. Buka file, edit manual (hapus <<<< ==== >>>>)

# 3. Add file yang sudah diperbaiki
git add nama-file.txt

# 4. Commit
git commit -m "Resolve conflict"

# Atau batalkan merge
git merge --abort
```

### Error Umum
```bash
# Error: "fatal: not a git repository"
# Solusi: Pastikan di folder yang sudah git init
git init

# Error: "Your branch is ahead of 'origin/main'"
# Solusi: Push commit yang belum ke-push
git push

# Error: "Your branch is behind 'origin/main'"
# Solusi: Pull update dari remote
git pull

# Error: rejected push
# Solusi: Pull dulu baru push
git pull
git push
```

---

## 💡 TIPS & BEST PRACTICES

### Pesan Commit yang Baik
```bash
# ❌ Buruk
git commit -m "update"
git commit -m "fix bug"

# ✅ Baik
git commit -m "Tambah fitur menambah tugas baru"
git commit -m "Fix bug menandai tugas selesai di todo list"
git commit -m "Update UI dashboard todo list - responsive mobile"
```

### Kapan Commit?
- Setiap selesai 1 fitur kecil
- Sebelum pindah task/fitur lain
- Sebelum istirahat/pulang
- Minimal 1x sehari

### Jangan Di-Commit
```bash
# Bikin file .gitignore
touch .gitignore

# Isi .gitignore:
node_modules/
vendor/
.env
*.log
.DS_Store
config/database.php
```

---

## 📞 CHEAT SHEET CEPAT

```bash
# Setup
git init
git remote add origin URL

# Daily
git status
git add .
git commit -m "pesan"
git push
git pull

# Branch
git branch
git checkout -b nama-branch
git merge nama-branch

# Undo
git checkout -- .
git reset HEAD~1
git revert commit-hash

# Info
git log --oneline
git diff
git remote -v
```

---

**Dibuat untuk Project: To-Do List App**
**Last Update: 2026**