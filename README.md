# Vajar LMS - Learning Management System

[![Docker Image](https://img.shields.io/docker/v/bariqid/vajar_lms_image?label=Docker%20Image)](https://hub.docker.com/r/bariqid/vajar_lms_image)
[![Laravel](https://img.shields.io/badge/Laravel-8.x-FF2D20?logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.0-777BB4?logo=php)](https://php.net)

Vajar LMS adalah sistem manajemen pembelajaran berbasis web yang dibangun dengan Laravel, dirancang untuk sekolah dan institusi pendidikan di Indonesia.

## 🚀 Features

### 📚 Academic Management
- **Virtual Classroom** dengan integrasi video conference (Zoom, Google Meet)
- **Subject Management** dengan Kompetensi Inti & Dasar (KI & KD)
- **Class System** untuk pengelompokan siswa dan guru
- **Lesson Planning (RPP)** digital

### 📖 Learning System
- **Teaching Materials** - Upload materi digital (PDF, Word, PPT)
- **Digital Assignments** - Penilaian pengetahuan & keterampilan
- **Interactive Quiz** - Quiz otomatis dengan multiple choice
- **Semester Assessment** - Sistem penilaian komprehensif

### 📱 Digital Attendance
- **QR Code Attendance** - Absensi menggunakan QR code
- **RFID Support** - Integrasi dengan kartu RFID
- **Real-time Tracking** - Monitoring kehadiran real-time

### 💬 Communication
- **WhatsApp Broadcast** - Integrasi dengan RuangWA API
- **Announcement System** - Pengumuman sekolah
- **Real-time Notifications** - Notifikasi in-app

### 📖 Library Management
- **Book Catalog** - Manajemen koleksi buku
- **Loan System** - Peminjaman dan pengembalian
- **Fines System** - Denda keterlambatan otomatis

### 👥 Role Management
- **Developer** - Full system access
- **Administrator** - School admin
- **Guru (Teacher)** - Class management & grading
- **Siswa (Student)** - Learning & submissions

## 🐳 Docker Deployment

### Quick Start

```bash
# Clone repository
git clone https://github.com/bariqid/vajar-lms.git
cd vajar-lms

# Copy environment file
cp .env.production.example .env

# Edit .env dengan password Anda
nano .env

# Start containers
docker compose up -d

# Run migrations & seeders
docker compose exec app php artisan migrate --seed

# Access application
open http://localhost:8080
```

### Default Credentials

```
🔐 Developer: root / root
🔐 Admin: admin / admin
👨‍🏫 Teacher: suyono / guru
👨‍🎓 Student: ridho / siswa
```

⚠️ **PENTING:** Ganti password default setelah login pertama kali!

## 🏗️ Architecture

### Multi-Stage Docker Build

```
Stage 1: Node.js (Assets)    →  ~18MB
Stage 2: Composer (Vendor)    →  ~120MB
Stage 3: PHP-FPM Alpine       →  ~280MB final image
```

### Tech Stack

- **Framework:** Laravel 8.x
- **PHP:** 8.0-FPM Alpine
- **Database:** MySQL 8.0
- **Web Server:** Nginx
- **Process Manager:** Supervisor
- **Caching:** OPcache + JIT enabled
- **Frontend:** Blade + Bootstrap 5 + JavaScript

### Performance Optimizations

- ✅ Multi-stage build (76% smaller image)
- ✅ OPcache + JIT enabled (3-5x faster PHP)
- ✅ Classmap authoritative autoloader
- ✅ Pre-compiled assets
- ✅ Layer caching optimized
- ✅ Production-ready security

## 📦 Project Structure

```
vajar-lms/
├── .github/workflows/       # CI/CD automation
│   └── deploy.yml          # Auto-deploy on push to master
├── app/                    # Laravel application code
├── bootstrap/              # Laravel bootstrap
├── config/                 # Configuration files
├── database/               # Migrations & seeders
├── docker/                 # Docker configurations
│   ├── nginx/             # Nginx config
│   ├── php/               # PHP config (opcache, upload)
│   ├── php-fpm/           # PHP-FPM pool config
│   ├── supervisor/        # Process manager config
│   ├── cron/              # Cron jobs
│   └── scripts/           # Entrypoint scripts
├── mysql/                  # MySQL configurations
│   └── conf.d/            # Custom MySQL settings
├── public/                 # Public assets
├── resources/              # Views, assets, lang
├── routes/                 # Application routes
├── storage/                # Storage (logs, cache, uploads)
├── tests/                  # Application tests
├── Dockerfile              # Optimized multi-stage build
├── docker-compose.yml      # Production docker compose
├── nginx-host.conf         # Nginx reverse proxy config
└── .env.production.example # Production environment example
```

## 🔧 Configuration

### Environment Variables

Key configurations in `.env`:

```bash
# Application
APP_NAME="Vajar LMS"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=mysql
DB_DATABASE=vajar_lms
DB_USERNAME=vajar_user
DB_PASSWORD=your_secure_password

# Fixed Password untuk Testing
DB_ROOT_PASSWORD=vajrasuperadmin123  # Recommended for dev
```

### Nginx Reverse Proxy

Config tersedia di `nginx-host.conf`:

```nginx
# Cloudflare Real IP
set_real_ip_from cloudflare_ranges;
real_ip_header CF-Connecting-IP;

# Proxy to Docker container
proxy_pass http://localhost:8080;
proxy_set_header X-Forwarded-Proto https;
```

### MySQL Optimization

Custom MySQL config di `mysql/conf.d/custom.cnf`:

```ini
[mysqld]
character-set-server=utf8mb4
collation-server=utf8mb4_unicode_ci
innodb_buffer_pool_size=256M
max_connections=200
```

## 🚀 CI/CD Deployment

### GitHub Actions Workflow

Otomatis deploy saat push ke branch `master`:

1. **Build** Docker image
2. **Push** ke Docker Hub (bariqid/vajar_lms_image)
3. **Deploy** ke server via SSH
4. **Migrate** database
5. **Clear** cache

### Required GitHub Secrets

Setup di repository settings → Secrets:

```
DOCKERHUB_USERNAME=llccnnzz
DOCKERHUB_TOKEN=dckr_pat_xxxxx
SSH_HOST=18.142.189.253
SSH_USERNAME=ubuntu
SSH_PRIVATE_KEY=<content of private key>
```

## 🔒 Security

### Best Practices

- ✅ CSRF protection enabled
- ✅ XSS protection headers
- ✅ Rate limiting (5 attempts per 15 min)
- ✅ Bcrypt password hashing
- ✅ SQL injection protection (Eloquent ORM)
- ✅ File upload validation
- ✅ Role-based access control (RBAC)

### Cloudflare Integration

```
Browser → Cloudflare (HTTPS) → Server (HTTP)
         Flexible SSL Mode
```

## 📊 Monitoring

### Health Check

Built-in health endpoint:

```bash
curl http://localhost:8080/health
# Response: healthy
```

### Container Status

```bash
docker compose ps
docker compose logs -f app
```

### Application Logs

```bash
# Laravel logs
tail -f storage/logs/laravel.log

# Docker logs
docker compose logs app --tail 100 -f
```

## 🛠️ Development

### Local Development

```bash
# Install dependencies
composer install
npm install

# Generate key
php artisan key:generate

# Run migrations
php artisan migrate --seed

# Build assets
npm run dev

# Start server
php artisan serve
```

### Build Docker Image

```bash
# Build latest
docker build -t bariqid/vajar_lms_image:latest .

# Build with version tag
docker build -t bariqid/vajar_lms_image:v2.0.0 .

# Push to Docker Hub
docker push bariqid/vajar_lms_image:latest
docker push bariqid/vajar_lms_image:v2.0.0
```

## 📖 Documentation

### API Endpoints

- `/auth/login` - User authentication
- `/auth/logout` - User logout
- `/e-presence/qr/clock-in` - QR attendance
- `/api/user` - Get current user (Sanctum)

### Database Seeders

Default seeders include:
- Roles & Permissions
- Demo users (admin, teachers, students)
- Academic structure (degrees, majors, classes)
- Sample courses & subjects

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 📝 License

This project is proprietary software owned by Dseva Digital Solution.

## 👥 Team

- **Maintainer:** Dseva Digital Solution
- **Repository:** https://github.com/bariqid/vajar-lms
- **Docker Hub:** https://hub.docker.com/r/bariqid/vajar_lms_image

## 🆘 Support

For support, email: support@dseva.id

---

**Version:** 2.0.0  
**Last Updated:** November 2025  
**Production Ready:** ✅
