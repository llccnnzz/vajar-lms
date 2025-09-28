# E-Learning App - Learning Management System

## 📋 Ringkasan Project

Ini adalah aplikasi **Learning Management System (LMS)** berbasis **Laravel 8** yang dirancang untuk sistem pendidikan sekolah dengan fitur-fitur lengkap untuk manajemen pembelajaran digital.

## 🏗️ Arsitektur & Teknologi

### Framework & Dependencies
- **Framework**: Laravel 8.x dengan PHP 7.3+
- **Database**: MySQL dengan migrasi terstruktur
- **Authentication**: Laravel Sanctum + Spatie Permission
- **Frontend**: Blade templates dengan Bootstrap
- **Package Tambahan**: 
  - `barryvdh/laravel-dompdf` - PDF generation
  - `maatwebsite/excel` - Excel import/export
  - `simplesoftwareio/simple-qrcode` - QR Code generation
  - `spatie/laravel-permission` - Role & Permission management
  - `yajra/laravel-datatables-oracle` - DataTables untuk tabel interaktif
  - `mtvs/eloquent-hashids` - Hashids untuk URL yang aman

## 👥 Sistem Role & Permission

Aplikasi memiliki **3 role utama** dengan permission yang berbeda:

### 1. Administrator
- Manajemen sistem penuh
- CRUD semua master data
- Monitoring dan laporan
- Pengaturan sistem

### 2. Guru (Teacher)
- Pengelolaan classroom
- Pembuatan materi pembelajaran
- Penilaian siswa
- Video conference
- Laporan kelas

### 3. Siswa (Student)
- Mengikuti pembelajaran
- Mengumpulkan tugas
- Mengikuti video conference
- Melihat nilai dan laporan

## 📚 Fitur-Fitur Utama

### 1. Manajemen Akademik
- **Kelas & Mata Pelajaran**: Pengelolaan class groups, subjects, courses
- **Tahun Ajaran & Semester**: Sistem periodisasi pembelajaran
- **Kompetensi Dasar**: Mapping kurikulum dan kompetensi
- **Rencana Pelaksanaan Pembelajaran (RPP)**: Perencanaan pembelajaran

### 2. Sistem Pembelajaran
- **Virtual Classroom**: Ruang kelas digital dengan video conference
- **Materi Pembelajaran**: Upload dan distribusi bahan ajar
- **Penugasan**: 
  - Pengetahuan (Knowledge Assessment)
  - Keterampilan (Skill Assessment) 
  - Penilaian Semester
- **Kehadiran Digital**: Sistem presensi dengan QR code

### 3. Sistem Penilaian
- **Penilaian Pengetahuan**: Tes tertulis, tugas, proyek
- **Penilaian Keterampilan**: Praktik, portofolio, produk
- **Penilaian Semester**: Evaluasi komprehensif
- **Laporan**: Export Excel/PDF untuk rapor

### 4. Komunikasi & Notifikasi
- **Pengumuman**: Broadcast informasi sekolah
- **WhatsApp Gateway**: Integrasi notifikasi WA
- **Broadcast WA**: Pengiriman pesan massal
- **Sistem Notifikasi**: Real-time notifications

### 5. Manajemen Data
- **Master Data**: Jurusan, posisi, shift, pengaturan libur
- **Import/Export**: Bulk data management
- **Backup & Restore**: Data management tools

### 6. Monitoring & Laporan
- **Activity Monitoring**: Tracking aktivitas pengguna
- **Class Attendance**: Laporan kehadiran kelas
- **School Present**: Laporan kehadiran sekolah
- **Dashboard Analytics**: Statistik dan grafik

## 🗄️ Struktur Database Utama

### Entitas Core
- `users` - Sistem autentikasi (polymorphic dengan students/teachers)
- `students` - Data siswa
- `teachers` - Data guru  
- `courses` - Mata pelajaran/kelas
- `class_groups` - Kelompok kelas
- `assignments` - Penugasan
- `attendances` - Kehadiran
- `video_conferences` - Video conference

### Relasi Kunci
- User → Student/Teacher (polymorphic)
- Course → ClassGroup, Teacher, Subject
- Assignment → Course (Knowledge/Skill)
- Student → Major, StudentClass
- Attendance → Course, Student

## 🎯 Workflow Aplikasi

1. **Admin** mengatur master data (jurusan, kelas, guru, siswa)
2. **Guru** membuat course dan mengelola classroom
3. **Siswa** bergabung ke classroom dan mengikuti pembelajaran
4. **Sistem** mencatat aktivitas, kehadiran, dan penilaian
5. **Laporan** dihasilkan untuk evaluasi dan monitoring

## 📁 Struktur Project

```
e-learning-app/
├── app/
│   ├── Http/Controllers/     # Controller untuk semua fitur
│   ├── Models/              # Model Eloquent
│   ├── Exports/             # Export Excel/PDF
│   ├── Imports/             # Import data
│   └── Mail/                # Email notifications
├── database/
│   ├── migrations/          # Database schema
│   └── seeders/            # Data seeding
├── resources/views/         # Blade templates
├── routes/
│   ├── web.php             # Web routes
│   └── api.php             # API routes
└── public/                 # Assets & storage
```

## 🔧 Setup & Installation

### Requirements
- PHP 7.3 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Composer
- Node.js & NPM

### Installation Steps
1. Clone repository
2. Install dependencies: `composer install`
3. Copy environment: `cp .env.example .env`
4. Generate key: `php artisan key:generate`
5. Configure database di `.env`
6. Run migrations: `php artisan migrate`
7. Seed data: `php artisan db:seed`
8. Serve application: `php artisan serve`

## 🚀 Fitur Unggulan

### 1. Multi-Role System
- Sistem permission yang fleksibel
- Akses berbeda berdasarkan peran pengguna
- Keamanan data yang terjamin

### 2. Real-time Communication
- Video conference terintegrasi
- Notifikasi real-time
- Chat dan broadcast messaging

### 3. Comprehensive Assessment
- Multiple assessment types
- Automated scoring
- Detailed reporting

### 4. Digital Attendance
- QR code based attendance
- Automatic tracking
- Comprehensive reports

### 5. Mobile Responsive
- Optimized for all devices
- Touch-friendly interface
- Progressive web app features

## 📊 Dashboard Features

### Admin Dashboard
- Student statistics by gender/major
- System overview
- User management
- System settings

### Teacher Dashboard
- Class management
- Student progress tracking
- Assignment management
- Video conference controls

### Student Dashboard
- Course enrollment
- Assignment submissions
- Grade tracking
- Calendar integration

## 🔒 Security Features

- Role-based access control
- CSRF protection
- SQL injection prevention
- XSS protection
- Secure file uploads
- Password encryption
- Session management

## 📈 Performance Optimizations

- Database indexing
- Query optimization
- Caching strategies
- Asset minification
- Lazy loading
- CDN integration ready

## 🛠️ Development Guidelines

### Code Standards
- PSR-4 autoloading
- Laravel best practices
- Clean code principles
- Comprehensive documentation

### Testing
- Unit tests untuk models
- Feature tests untuk controllers
- Integration tests untuk workflows

## 📝 License

MIT License - Lihat file LICENSE untuk detail lengkap.

## 🤝 Contributing

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## 📞 Support

Untuk pertanyaan dan dukungan teknis, silakan hubungi tim development atau buat issue di repository.

---

**Dibuat dengan ❤️ untuk pendidikan digital yang lebih baik**
