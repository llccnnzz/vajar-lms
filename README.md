# 🎓 Vajar LMS - Learning Management System

<p align="center">
  <strong>Sistem Manajemen Pembelajaran Digital untuk Sekolah Indonesia</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-8.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 8.x">
  <img src="https://img.shields.io/badge/PHP-8.0-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.0">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL 8.0">
  <img src="https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker">
  <img src="https://img.shields.io/badge/Bootstrap-5.1-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 5">
</p>

---

## 📋 Daftar Isi

- [Tentang Project](#-tentang-project)
- [Fitur Utama](#-fitur-utama)
- [Tech Stack](#-tech-stack)
- [Arsitektur](#-arsitektur)
- [Instalasi](#-instalasi)
- [Konfigurasi](#-konfigurasi)
- [Development](#-development)
- [Docker Deployment](#-docker-deployment)
- [Database](#-database)
- [Artisan Commands](#-artisan-commands)
- [Kontribusi](#-kontribusi)
- [Lisensi](#-lisensi)

---

## 🎯 Tentang Project

**Vajar LMS** adalah Learning Management System (LMS) berbasis web yang dirancang khusus untuk kebutuhan sekolah di Indonesia. Aplikasi ini mendukung 4 jenjang pendidikan: **SD, SMP, SMA, dan SMK** dengan fitur yang dapat disesuaikan untuk setiap level.

### 🌟 Konsep Multi-Tenant

Vajar LMS menggunakan konsep **multi-tenant**, di mana satu aplikasi dapat diinstal dan digunakan oleh banyak sekolah secara independen. Setiap instance LMS dikelola melalui **LMS Superadmin** yang berfungsi sebagai:
- Portal monitoring seluruh LMS yang terinstal
- Pintu masuk untuk instalasi LMS baru
- Manajemen dan pengawasan seluruh instance LMS

### 👥 Role & Stakeholder

Platform ini melayani 4 role utama:

1. **👨‍💻 Developer** - Super admin dengan akses penuh ke sistem
2. **👨‍💼 Administrator** - Admin sekolah yang mengelola data master dan monitoring
3. **👨‍🏫 Guru** - Mengelola kelas, materi, penilaian, dan presensi
4. **👨‍🎓 Siswa** - Mengakses materi, mengerjakan tugas/quiz, dan melihat nilai

---

## ✨ Fitur Utama

### 📚 Manajemen Akademik

- ✅ **Data Jurusan & Kelas** - Pengelolaan struktur akademik sekolah
- ✅ **Tahun Ajaran & Semester** - Manajemen periode pembelajaran
- ✅ **Mata Pelajaran (Subject)** - CRUD mata pelajaran
- ✅ **Course Management** - Mata pelajaran per kelas per tahun ajaran
- ✅ **Student Class** - Penempatan siswa ke kelas
- ✅ **Kompetensi Inti & Dasar (KI & KD)** - Standar kurikulum nasional

### 🏫 Pembelajaran (Classroom)

#### Untuk Guru:
- ✅ **Home Classroom** - Dashboard kelas ajar
- ✅ **Materi/Bahan Ajar** - Upload materi digital dengan video course
- ✅ **Video Conference** - Integrasi Jitsi Meet untuk kelas virtual
- ✅ **Broadcast WhatsApp** - Kirim pesan ke siswa via WhatsApp Gateway (Fonnte)
- ✅ **Absensi Kelas** - Presensi per pertemuan
- ✅ **RPP Digital** - Rencana Pelaksanaan Pembelajaran
- ✅ **Kejadian Siswa** - Catatan perilaku/insiden siswa
- ✅ **Quiz Interaktif** - Auto-grading multiple choice + essay grading
- ✅ **Penilaian Lengkap** - Pengetahuan, Keterampilan, Semester, Quiz

#### Untuk Siswa:
- ✅ **Akses Materi** - Lihat dan download materi ajar
- ✅ **Kerjakan Tugas** - Submit tugas pengetahuan & keterampilan
- ✅ **Ikuti Quiz** - Quiz dengan timer dan auto-submit
- ✅ **Lihat Nilai** - Rekap nilai per mata pelajaran
- ✅ **Kalender Akademik** - Jadwal tugas dan quiz

### 📖 Perpustakaan Digital (E-Library)

#### Perpustakaan Fisik:
- ✅ **Katalog Buku** - Manajemen koleksi buku dengan kategori
- ✅ **Sistem Peminjaman** - Borrow, Return, Extend
- ✅ **Denda Otomatis** - Perhitungan denda keterlambatan
- ✅ **Import Excel** - Import data buku massal

#### E-Book System (Fitur Unggulan):
**Admin:**
- ✅ **Dashboard Statistik** - Total e-book, akses aktif, pending, populer
- ✅ **CRUD E-Book** - Upload PDF dengan auto-generate cover
- ✅ **CRUD Kategori** - Manajemen kategori e-book + import Excel
- ✅ **Manajemen Akses** - Approve/reject request akses siswa & guru
- ✅ **Import Massal** - Import metadata + PDF files via Excel
- ✅ **Pengaturan Fleksibel** - Durasi akses, batas jumlah, max ukuran file
- ✅ **Auto-Generate Cover** - Cover dari halaman pertama PDF (Imagick)
- ✅ **Auto-Calculate Pages** - Hitung total halaman PDF otomatis

**Siswa & Guru:**
- ✅ **Katalog E-Book** - Browse dengan search & filter kategori
- ✅ **Request Akses** - Request akses e-book dengan validasi limit
- ✅ **Akses E-Book Saya** - Tracking status request (pending/approved)
- ✅ **PDF Viewer Embedded** - Baca e-book langsung di browser (PDF.js)
- ✅ **Fullscreen Viewer** - Mode fullscreen tanpa sidebar
- ✅ **Secure Streaming** - PDF dari private storage (tidak bisa diakses langsung)
- ✅ **Access Validity** - Auto-check expiry date

### 📱 Presensi Digital

- ✅ **E-Presence** - QR Code dan RFID
- ✅ **Presensi Sekolah** - Per bulan, per kelas
- ✅ **Presensi Kelas Ajar** - Per mata pelajaran
- ✅ **Export Excel & PDF** - Rekap presensi multi-kelas, multi-bulan

### 📊 Penilaian

- ✅ **Penilaian Pengetahuan** - Knowledge assessment
- ✅ **Penilaian Keterampilan** - Skill assessment
- ✅ **Penilaian Semester** - Bobot konfigurabel per komponen
- ✅ **Penilaian Quiz** - Auto-grading + manual grading essay
- ✅ **Export Nilai** - Excel & PDF (single/multiple mata pelajaran)

### 💬 Komunikasi

- ✅ **Pengumuman** - Announcement system
- ✅ **WhatsApp Gateway** - Integrasi Fonnte API
- ✅ **Notifikasi In-App** - Real-time notifications

### ⚙️ Pengaturan

- ✅ **Setup Aplikasi** - Logo, nama, konfigurasi sekolah
- ✅ **Kustomisasi Nama Menu** - 56 menu labels (admin + guru)
- ✅ **Setup Hari Libur** - Kalender libur sekolah
- ✅ **Error Logs Monitoring** - Tracking error aplikasi
- ✅ **Shift Management** - Manajemen shift presensi

---

## 🛠️ Tech Stack

### Backend
- **Framework:** Laravel 8.x
- **Language:** PHP 7.3+ / 8.0+
- **Database:** MySQL 8.0
- **ORM:** Eloquent ORM
- **Authentication:** Laravel Sanctum (API token)
- **Authorization:** Spatie Laravel Permission (RBAC)
- **URL Security:** mtvs/eloquent-hashids (Hashids untuk secure URL)

### Frontend
- **Template Engine:** Laravel Blade Templates
- **CSS Framework:** Bootstrap 5.1.3
- **Icons:** Boxicons, Material Design Icons (mdi)
- **DataTables:** Yajra Laravel DataTables (server-side)
- **PDF Viewer:** PDF.js (embedded viewer untuk e-book)
- **Alert/Dialog:** SweetAlert2
- **Asset Bundler:** Laravel Mix (webpack)
- **File Upload:** FilePond (dengan plugins validation)
- **Calendar:** FullCalendar.js

### Key Packages
- **barryvdh/laravel-dompdf** (v1.0) - PDF generation
- **maatwebsite/excel** (v3.1) - Excel import/export
- **simplesoftwareio/simple-qrcode** (~4) - QR code generation
- **spatie/laravel-permission** (v5.4) - Role & Permission
- **yajra/laravel-datatables-oracle** (v9.18) - DataTables
- **intervention/image** (v2) - Image processing
- **predis/predis** (v2.0) - Redis support
- **ext-imagick** - ImageMagick extension (PDF cover generation)

### Infrastructure
- **Server:** Nginx + PHP-FPM 8.0 (Alpine Linux)
- **Containerization:** Docker + Docker Compose
- **Process Manager:** Supervisor (Nginx + PHP-FPM)
- **OS Base Image:** php:8.0-fpm-alpine (multi-stage build)
- **Node.js:** Node 18 Alpine (asset compilation)
- **Caching:** OPcache + JIT enabled (3-5x faster PHP)

### Third-Party Services
- **Video Conference:** Jitsi Meet (external integration)
- **WhatsApp Gateway:** Fonnte API
- **Email:** SendGrid (production), Laravel Mail (development)

---

## 🏗️ Arsitektur

### Arsitektur Umum
```
Monolithic MVC + Service Layer
├── Server-Side Rendering (Blade)
├── Client-Side JavaScript (Vanilla JS + Axios)
├── MySQL 8.0 dengan Eloquent ORM
├── Session-based Authentication + Sanctum API
├── RBAC Authorization (4 roles, 50+ permissions)
└── Multi-Stage Docker Build (280MB final image)
```

### Multi-Stage Docker Build
```
Stage 1: Node.js 18 Alpine    →  Compile assets (~18MB)
Stage 2: Composer 2.x         →  Install vendor (~120MB)
Stage 3: PHP 8.0-FPM Alpine   →  Final image (~280MB)
```

**Performance Optimizations:**
- ✅ Multi-stage build (76% smaller image)
- ✅ OPcache + JIT enabled (3-5x faster PHP)
- ✅ Classmap authoritative autoloader
- ✅ Pre-compiled assets
- ✅ Layer caching optimized

### Database Schema Highlights
- **Polymorphic Relationships** - User → Student/Teacher, EbookAccess → Student/Teacher
- **Hashids Encoding** - Secure URL untuk semua entity (users, courses, ebooks, dll)
- **RBAC** - 4 roles (Developer, Administrator, Guru, Siswa) dengan granular permissions
- **Soft Deletes** - Untuk data integrity (users, ebooks, courses)

---

## 🚀 Instalasi

### Prerequisites
- PHP 8.0 atau lebih tinggi
- Composer 2.x
- Node.js 18+ & NPM
- MySQL 8.0
- Docker & Docker Compose (untuk deployment)
- ImageMagick + Ghostscript (untuk PDF cover generation)

### Step 1: Clone Repository
```bash
git clone https://github.com/llccnnzz/vajar-lms.git
cd vajar-lms
```

### Step 2: Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### Step 3: Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Setup
```bash
# Edit .env untuk konfigurasi database
nano .env

# Run migrations
php artisan migrate

# Seed database (roles, permissions, demo data)
php artisan db:seed
```

### Step 5: Storage Link
```bash
# Create symbolic link for storage
php artisan storage:link
```

### Step 6: Build Assets
```bash
# Build frontend assets
npm run dev

# Or untuk production
npm run production
```

### Step 7: Start Development Server
```bash
# Start Laravel server
php artisan serve

# Aplikasi akan berjalan di: http://localhost:8000
```

---

## ⚙️ Konfigurasi

### Environment Variables

Edit file `.env` dan sesuaikan konfigurasi berikut:

#### Application
```env
APP_NAME="Vajar LMS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

#### Database
Konfigurasikan koneksi database MySQL di file `.env`:
- Database driver (MySQL 8.0)
- Host dan port
- Nama database
- Username dan password

#### Email
Konfigurasikan SMTP untuk pengiriman email di file `.env`.

#### Third-Party Services
Konfigurasikan API key untuk layanan eksternal di file `.env`:
- **WhatsApp Gateway** - Untuk broadcast pesan ke siswa/guru
- **SendGrid** - Untuk email transactional (production)

#### Security
Konfigurasikan security settings di file `.env`:
- Hashids salt untuk secure URL encoding
- Hashids length untuk panjang ID

#### Image & PDF Processing
Konfigurasikan image processing di file `.env`:
- ImageMagick driver untuk PDF cover generation
- PDF font cache path
- DOMPDF remote file access

---

## 💻 Development

### Development Commands

```bash
# Run development server
php artisan serve

# Watch assets (hot reload)
npm run watch

# Build assets for production
npm run production

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run tests
php artisan test
```

### Default Credentials

Setelah seeding, gunakan credentials berikut:

**Developer:**
```
Username: root
Password: root
```

**Administrator:**
```
Username: admin
Password: admin
```

**Guru:**
```
Username: suyono
Password: guru
```

**Siswa:**
```
Username: ridho
Password: siswa
```

⚠️ **PENTING:** Ganti password default setelah login pertama kali!

---

## 🐳 Docker Deployment

### Quick Start dengan Docker

```bash
# Copy environment file
cp .env.example .env

# Edit .env dengan konfigurasi Anda
nano .env

# Start containers
docker compose up -d

# Run migrations & seeders
docker compose exec app php artisan migrate --seed

# Access application
open http://localhost:8080
```

### Docker Compose Services

```yaml
services:
  app:       # Laravel application (Nginx + PHP-FPM + Supervisor)
  mysql:     # MySQL 8.0 database
  phpmyadmin: # phpMyAdmin (optional, port 8081)
```

### Build Docker Image

```bash
# Build latest
docker build -t llccnnzz/vajar-lms:latest .

# Build with version tag
docker build -t llccnnzz/vajar-lms:v2.0.0 .

# Push to Docker Hub
docker push llccnnzz/vajar-lms:latest
```

### Container Management

```bash
# View container status
docker compose ps

# View logs
docker compose logs -f app

# Restart containers
docker compose restart

# Stop containers
docker compose down
```

---

## 🗄️ Database

### Migrations

```bash
# Run migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Reset database
php artisan migrate:fresh

# Reset & seed
php artisan migrate:fresh --seed
```

### Seeders

```bash
# Seed all
php artisan db:seed

# Seed specific seeder
php artisan db:seed --class=CoreCompetenceSeeder
php artisan db:seed --class=MenuLabelSeeder
```

### Key Tables

- **users** - User accounts (polymorphic ke Student/Teacher)
- **students** - Data siswa
- **teachers** - Data guru
- **class_groups** - Kelas (dengan degree/tingkatan)
- **courses** - Mata pelajaran per kelas per tahun ajaran
- **ebooks** - E-book digital dengan PDF files
- **ebook_accesses** - Request akses e-book (polymorphic borrower)
- **teaching_materials** - Materi ajar dengan video course
- **quizzes** - Quiz dengan questions & options
- **assignments** - Tugas pengetahuan & keterampilan
- **menu_labels** - Kustomisasi nama menu (56 labels)

---

## 🔧 Artisan Commands

### User Management

```bash
# Create admin user (untuk provisioning dari Superadmin)
php artisan user:create-admin "Admin Name" admin@example.com admin password

# JSON output mode (untuk parsing otomatis)
php artisan user:create-admin "Admin Name" admin@example.com admin password --json
```

### E-Book Maintenance

```bash
# Auto-expire akses e-book yang melewati expiry_date
php artisan ebooks:expire

# Cleanup data expired/rejected >30 hari
php artisan ebooks:cleanup

# Cleanup dengan custom threshold
php artisan ebooks:cleanup --days=60
```

### Cache Management

```bash
# Clear all cache
php artisan cache:clear

# Clear config cache
php artisan config:clear

# Clear route cache
php artisan route:clear

# Clear view cache
php artisan view:clear
```

---

## 📊 Monitoring

### Health Check

Built-in health endpoint:

```bash
curl http://localhost:8000/health
# Response: healthy
```

### Application Logs

```bash
# Laravel logs
tail -f storage/logs/laravel.log

# Docker logs (jika menggunakan Docker)
docker compose logs app --tail 100 -f
```

### Error Logs Monitoring

Admin dapat melihat error logs dari halaman Settings → Error Logs.

---

## 🔒 Security

### Best Practices

- ✅ CSRF protection enabled
- ✅ XSS protection headers
- ✅ Rate limiting (5 attempts per 15 min)
- ✅ Bcrypt password hashing
- ✅ SQL injection protection (Eloquent ORM)
- ✅ File upload validation (size, type, extension)
- ✅ Role-based access control (RBAC)
- ✅ Hashids encoding untuk secure URL
- ✅ Private storage untuk e-book PDF (tidak bisa diakses langsung)

### File Access Control

E-book PDF disimpan di `storage/app/ebooks/` (private storage) dan hanya bisa diakses melalui controller dengan validasi:
- Ownership check (apakah user punya akses)
- Status check (approved, not expired)
- Role-based permission check

---

## 🤝 Kontribusi

Project ini dikembangkan sebagai solusi LMS untuk sekolah di Indonesia. Kontribusi dan saran sangat diterima!

### Development Guidelines

1. Fork repository
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

### Code Style

Project ini menggunakan **PSR-12** code style. Pastikan kode Anda mengikuti standar ini.

---

## 📄 Lisensi

Project ini adalah proprietary software milik **Dseva Digital Solution**.

---

## 📞 Kontak & Support

Untuk pertanyaan, bug report, atau feature request, silakan hubungi:
- **Email:** support@dseva.id
- **Maintainer:** Dseva Digital Solution

---

<p align="center">
  <strong>Dibuat dengan ❤️ untuk digitalisasi pendidikan Indonesia</strong>
</p>

<p align="center">
  <strong>Version:</strong> 2.0.0 | <strong>Last Updated:</strong> Maret 2026 | <strong>Production Ready:</strong> ✅
</p>
