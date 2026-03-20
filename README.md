# SDN 103 Manado - Sistem Informasi Akademik Sekolah Terpadu

Sistem Informasi Akademik dan Portal E-Learning untuk SDN 103 Manado. Aplikasi ini mengintegrasikan profil sekolah (Landing Page) dengan panel administrasi akademik yang lengkap untuk berbagai aktor di sekolah. Dibangun menggunakan **Laravel 11**, **ReactJS**, dan **Tailwind CSS**.

## Fitur Utama

Sistem ini memiliki 4 role pengguna utama dengan hak akses yang terspesialisasi:

### 1. 👑 Admin (Manajemen Pusat)
- **Akademik**: Manajemen data Guru, Siswa, Kelas, Mata Pelajaran, Jadwal Pelajaran, Nilai, dan Presensi.
- **E-Learning**: Manajemen Materi Pembelajaran dan Tugas.
- **Konten**: Manajemen Berita/Artikel web, Pengumuman, Pengaduan Masyarakat, dan Kalender Akademik.
- **Sistem**: Manajemen Akun Pengguna (CRUD semua role).

### 2. 👨‍🏫 Guru
- Melihat Jadwal Mengajar personal.
- Mengelola E-Learning (Membagikan Materi & Tugas untuk kelas yang diajar).
- Menginput dan memantau Nilai serta Presensi siswa.

### 3. 👦 Siswa
- Melihat Jadwal Pelajaran per hari/minggu.
- Mengakses dan mendownload Materi E-Learning serta mengecek Tugas.
- Melihat Riwayat Presensi pribadi dan Transkrip Nilai.

### 4. 👨‍👩‍👦 Orang Tua
- Memantau perkembangan akademik anak (melihat Nilai dan Presensi).
- Memeriksa Pengumuman resmi dari sekolah.

## Teknologi yang Digunakan
- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend Panel (Dashboard)**: Laravel Blade Components + Tailwind CSS
- **Frontend Landing Page**: ReactJS + Vite + Tailwind CSS
- **Database**: MySQL / SQLite (Bawaan Laravel)

---

## Struktur Direktori Utama (File Tree)

Berikut adalah ringkasan struktur folder utama dalam project ini yang memisahkan logika backend dan frontend secara modular:

```text
sdn-103-manado/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Admin/         # Controller CRUD untuk panel Admin (Guru, Kelas, Nilai, dll)
│   │       ├── Api/           # API Controllers untuk request React Frontend
│   │       ├── Auth/          # Authentication Controllers (Breeze)
│   │       ├── Guru/          # Controller logika untuk panel Guru
│   │       ├── Ortu/          # Controller logika untuk panel Orang Tua
│   │       └── Siswa/         # Controller logika untuk panel Siswa
│   └── Models/                # Eloquent Models & Relasi (User, Guru, Siswa, Jadwal, dll)
├── database/
│   ├── migrations/            # Skema tabel database lengkap
│   └── seeders/               # Database seeders (untuk data dummy/initial)
├── public/                    # Public assets (images, uploads, compiled CSS/JS)
├── resources/
│   ├── css/                   # Tailwind CSS source files (app.css)
│   ├── js/                    # React JS source (untuk Landing Page interaktif)
│   │   ├── components/        # React Components (Navbar, Footer, dll)
│   │   └── pages/             # React Pages (Beranda, Profil, Berita, dll)
│   └── views/                 # Laravel Blade Templates (Dashboard UI)
│       ├── admin/             # View admin panels (Sub-folder: guru, mapel, materi, dll)
│       ├── auth/              # View halaman login & register
│       ├── guru/              # View dashboard spesifik Guru
│       ├── layouts/           # Template layout master (dashboard.blade.php, app.blade.php)
│       ├── ortu/              # View dashboard spesifik Orang Tua
│       └── siswa/             # View dashboard spesifik Siswa
├── routes/
│   ├── api.php                # API Routes untuk React JS backend connection
│   └── web.php                # Web Routes lengkap (Middleware role, Dashboard, Landing Page)
├── .env.example               # Template environment configuration file
├── composer.json              # Konfigurasi dependensi PHP/Laravel
├── package.json               # Konfigurasi dependensi Node.js/NPM (React/Tailwind/Vite)
├── tailwind.config.js         # Konfigurasi utilitas Tailwind CSS
└── vite.config.js             # Konfigurasi Vite bundler
```

---

## Cara Instalasi & Menjalankan Project Locally

Pastikan Anda sudah menginstal **PHP 8.2+**, **Composer**, **Node.js (NPM)**, dan server database seperti MySQL (opsional jika ingin memakai SQLite bawaan Laravel).

1. **Clone Repository ini**
   ```bash
   git clone https://github.com/adistianherlambang/Test-Case-2-SDN-103-Manado.git
   cd Test-Case-2-SDN-103-Manado/sdn-103-manado
   ```

2. **Install dependensi PHP (Composer)**
   ```bash
   composer install
   ```

3. **Install dependensi Node (NPM) & Build Assets**
   ```bash
   npm install
   npm run build
   # (atau untuk development frontend: npm run dev)
   ```

4. **Konfigurasi Environment Database**
   Salin file environtment bawaan dan generate APP_KEY Laravel.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Catatan: Secara default `.env` sudah dikonfigurasi menggunakan SQLite (`DB_CONNECTION=sqlite`). Jika ingin menggunakan MySQL, ubah variabel `DB_*` di dalam file `.env`.*

5. **Migrasi Database (dan Seeding opsional)**
   Menjalankan skema database dan membuat file database sqlite secara otomatis (jika ada prompt).
   ```bash
   php artisan migrate
   ```
   *(Opsional: tambahkan `--seed` jika Anda memiliki seed data awalan yang mengkreasikan admin default, misal: `php artisan migrate --seed`)*

6. **Jalankan Server Development**
   ```bash
   php artisan serve
   ```
   Aplikasi siap diakses!
   - **Landing Page (React)**: Buka `http://localhost:8000/`
   - **Dashboard Login**: Buka `http://localhost:8000/login`

---
*Dikembangkan untuk Test Case Website Sistem Informasi Akademik Sekolah Terpadu SDN 103 Manado.*
