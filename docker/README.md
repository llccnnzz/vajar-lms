# Docker Configuration untuk E-Learning System

## Overview
Konfigurasi Docker ini dirancang untuk menjalankan aplikasi Laravel e-learning dengan menggunakan database eksternal yang sudah berjalan di container terpisah.

## Struktur File
```
docker/
├── nginx/
│   └── default.conf          # Konfigurasi Nginx
├── supervisor/
│   └── supervisord.conf      # Konfigurasi Supervisor
├── scripts/
│   └── entrypoint.sh         # Script startup
└── README.md                 # Dokumentasi ini
```

## Requirements
- Docker & Docker Compose
- Database eksternal (MySQL/MariaDB) yang sudah berjalan
- Port 8080 tersedia di host

## Cara Menjalankan

### 1. Persiapan Environment
```bash
# Copy file environment
cp env.docker.example .env

# Edit konfigurasi database di .env
# Sesuaikan DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

### 2. Build dan Jalankan
```bash
# Build image
docker-compose build

# Jalankan container
docker-compose up -d

# Lihat logs
docker-compose logs -f app
```

### 3. Setup Aplikasi (Opsional)
```bash
# Masuk ke container
docker-compose exec app sh

# Jalankan migrasi (jika diperlukan)
php artisan migrate

# Jalankan seeder (jika diperlukan)
php artisan db:seed

# Generate storage link
php artisan storage:link
```

## Konfigurasi

### Database
Aplikasi menggunakan database eksternal. Pastikan:
- Database sudah berjalan dan accessible
- Konfigurasi database di `.env` sudah benar
- `DB_HOST` menggunakan `host.docker.internal` untuk akses dari container ke host

### Storage
Volume yang di-mount:
- `./storage` → `/var/www/html/storage` (Laravel storage)
- `./public/storages` → `/var/www/html/public/storages` (File uploads)
- `./public/quiz-answers` → `/var/www/html/public/quiz-answers` (Quiz answers)

### File-based Storage
Aplikasi menggunakan file-based storage untuk:
- Cache (file driver)
- Session storage (file driver)
- Queue (sync driver)

## Services

### App Service
- **Image**: Custom PHP 8.0-FPM dengan Nginx
- **Port**: 8080 (host) → 80 (container)
- **Features**:
  - PHP 8.0 dengan extensions yang diperlukan
  - Nginx web server
  - Supervisor untuk process management
  - Full PHP application tanpa frontend build tools
  - File-based cache dan session storage

## Troubleshooting

### Container tidak bisa start
```bash
# Cek logs
docker-compose logs app

# Cek status container
docker-compose ps
```

### Database connection error
- Pastikan database eksternal sudah berjalan
- Cek konfigurasi `DB_HOST` di `.env`
- Untuk Docker Desktop: gunakan `host.docker.internal`
- Untuk Linux: gunakan IP host atau `172.17.0.1`

### Permission error
```bash
# Fix permissions
sudo chown -R $USER:$USER storage/
sudo chmod -R 755 storage/
```

### Asset tidak muncul
```bash
# Rebuild container
docker-compose build --no-cache
docker-compose up -d
```

## Development

### Development mode
Ubah `APP_DEBUG=true` di `.env` untuk development mode.

## Production Deployment

### Optimasi untuk production
```bash
# Optimize Laravel
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache

# Optimize Composer
docker-compose exec app composer install --optimize-autoloader --no-dev
```

### Security
- Pastikan `APP_DEBUG=false` di production
- Gunakan HTTPS dengan reverse proxy
- Set proper file permissions
- Regular security updates

## Monitoring

### Health check
```bash
# Cek status services
docker-compose ps

# Cek resource usage
docker stats
```

### Logs
```bash
# Semua logs
docker-compose logs

# Logs specific service
docker-compose logs app
```
