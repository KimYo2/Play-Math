# Play Math

**Play Math** adalah platform belajar dan kuis matematika interaktif berbasis web yang dibangun menggunakan **Laravel 12** dan **Tailwind CSS**. Aplikasi ini dirancang untuk membuat pembelajaran matematika menjadi menyenangkan dengan sistem gamifikasi seperti XP, badge, dan leaderboard.

## 🚀 Fitur Utama

### 1. Pembelajaran & Kuis Interaktif
- **Modul Pelajaran**: Materi matematika yang terstruktur rapi dengan format yang mudah dibaca.
- **Kuis Cerdas**:
  - **Timer**: Batas waktu pengerjaan untuk melatih kecepatan.
  - **Auto-save**: Jawaban tersimpan otomatis, aman jika browser tertutup.
  - **Sistem Penilaian**: Kalkulasi skor instan dan pemberian XP berdasarkan performa.
  - **Reward**: Dapatkan badge/pencapaian khusus setelah menyelesaikan tantangan tertentu.

### 2. Gamifikasi & Sosial
- **Leaderboard**: Peringkat siswa berdasarkan XP (All-time, Mingguan, Bulanan).
- **Profil Pengguna**: Statistik lengkap (total kuis, rata-rata skor), koleksi badge, dan riwayat aktivitas.
- **Sistem Level**: Naik level seiring bertambahnya XP.

### 3. Tampilan Modern & Responsif
- **Dark/Light Mode**: Dukungan tema gelap dan terang yang nyaman di mata (tersimpan di local storage).
- **Desain Responsif**: Tampilan optimal di desktop, tablet, maupun ponsel.
- **UI Interaktif**: Navigasi lancar, transisi halus, dan umpan balik visual yang jelas.

### 4. Panel Admin
Dashboard khusus untuk administrator mengelola konten:
- **Manajemen Pelajaran**: Buat, edit, dan hapus materi pelajaran.
- **Manajemen Kuis**: Buat soal, atur jawaban benar, dan bobot nilai.
- **Monitoring**: Pantau aktivitas dan perkembangan pengguna.

---

## 🛠️ Prasyarat Sistem

Sebelum memulai, pastikan komputer Anda telah terinstal:
- **PHP** >= 8.2
- **Composer** (untuk dependensi PHP)
- **Node.js** >= 18 & **NPM** (untuk aset frontend)
- **Database**: SQLite (bawaan, disarankan untuk dev) atau MySQL.

---

## 📥 Cara Instalasi & Setup

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di komputer lokal Anda (Localhost).

### 1. Clone Repository
Unduh kode sumber proyek ini ke komputer Anda.
```bash
git clone https://github.com/username/play-math.git
cd play-math
```

### 2. Install Dependensi
Install paket-paket yang dibutuhkan oleh Laravel dan frontend.
```bash
# Install dependensi PHP
composer install

# Install dependensi Frontend
npm install
```

### 3. Konfigurasi Environment
Salin file konfigurasi contoh dan buat kunci enkripsi aplikasi.
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Setup Database
Secara default, aplikasi menggunakan **SQLite**.
- Buat file database kosong:
```bash
# Windows
type nul > database/database.sqlite

# Mac/Linux
touch database/database.sqlite
```
- Jalankan migrasi dan seeder (mengisi data awal dan akun demo):
```bash
php artisan migrate --seed
```
> **Catatan:** Jika ingin menggunakan MySQL, edit file `.env` dan sesuaikan `DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.

### 5. Jalankan Aplikasi
Anda perlu menjalankan dua perintah di terminal yang berbeda:

**Terminal 1 (Server Laravel):**
```bash
php artisan serve
```

**Terminal 2 (Build Frontend):**
```bash
npm run dev
```

Aplikasi sekarang dapat diakses di: **http://127.0.0.1:8000**

---

## 📖 Cara Menggunakan Website

### Untuk Siswa (Pengguna Umum)
1. **Registrasi/Login**: Buat akun baru atau masuk dengan akun demo (`student@example.com` / `password123`).
2. **Dashboard**: Lihat ringkasan proges dan materi yang tersedia.
3. **Mulai Belajar**: Buka menu **Pelajaran**, pilih topik, dan pelajari materinya.
4. **Kerjakan Kuis**: Klik tombol kuis di akhir pelajaran. Jawab pertanyaan sebelum waktu habis.
5. **Cek Peringkat**: Buka menu **Leaderboard** untuk melihat posisi Anda dibandingkan siswa lain.
6. **Personalisasi**: Buka menu profil untuk melihat statistik atau ubah tema (ikon matahari/bulan di navbar).

### Untuk Admin
1. **Login Admin**: Masuk dengan akun admin (`admin@example.com` / `admin123`).
2. **Akses Admin Panel**: Klik menu "Admin" atau akses `/admin/dashboard`.
3. **Kelola Konten**:
   - Menu **Lessons**: Tambah modul matematika baru.
   - Menu **Quizzes**: Buat soal-soal baru yang terhubung dengan pelajaran.

---

## 🐛 Troubleshooting

- **Error Database**: Pastikan file `database.sqlite` ada atau kredensial MySQL benar di `.env`.
- **Tampilan Berantakan**: Pastikan `npm run dev` sedang berjalan agar CSS dimuat dengan benar.
