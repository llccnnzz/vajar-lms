# Inactive User Notification to Admin System

## Overview
Sistem notifikasi yang mengirim email ke admin untuk memberitahu tentang guru dan siswa yang tidak aktif selama periode tertentu.

## Perubahan Konsep
- **Sebelum**: Mengirim notifikasi ke guru/siswa yang tidak aktif
- **Sesudah**: Mengirim notifikasi ke admin tentang guru/siswa yang tidak aktif

## Components

### 1. Job Class
- **File**: `app/Jobs/SendInactiveUserNotificationToAdminJob.php`
- **Function**: Mencari guru dan siswa yang tidak aktif, mengirim email ke admin

### 2. Mail Class
- **File**: `app/Mail/InactiveUserNotificationToAdminMail.php`
- **Function**: Mengatur template dan data email notifikasi untuk admin

### 3. Email Template
- **File**: `resources/views/emails/inactive-user-notification-to-admin.blade.php`
- **Function**: Template HTML untuk email notifikasi admin

### 4. Artisan Command
- **File**: `app/Console/Commands/SendInactiveUserNotificationCommand.php`
- **Command**: `php artisan users:send-inactive-notification`

### 5. Scheduler Configuration
- **File**: `app/Console/Kernel.php`
- **Schedule**: Harian pukul 09:00 WIB

## Email Configuration

### Admin Email Setting
Tambahkan konfigurasi berikut di file `.env`:
```env
# Admin email untuk notifikasi pengguna tidak aktif
MAIL_ADMIN_EMAIL=admin@school.com
```

Jika `MAIL_ADMIN_EMAIL` tidak diset, sistem akan menggunakan `MAIL_FROM_ADDRESS` sebagai fallback.

## Features

### 1. Comprehensive Reporting
- Menampilkan daftar guru tidak aktif
- Menampilkan daftar siswa tidak aktif
- Ringkasan total pengguna tidak aktif

### 2. Detailed Information
- Nama pengguna
- Email pengguna
- Tanggal terakhir aktivitas
- Status login (belum pernah login)

### 3. Admin-Friendly Interface
- Design yang mudah dibaca
- Rekomendasi tindakan
- Link ke dashboard admin

## Usage

### Manual Execution
```bash
php artisan users:send-inactive-notification
```

### Automatic Execution
Scheduler akan menjalankan command ini setiap hari pukul 09:00 WIB.

### Queue Configuration
Pastikan queue worker berjalan:
```bash
php artisan queue:work
```

## Email Template Features

### 1. Visual Design
- Header dengan warna merah untuk perhatian
- Layout yang responsif
- Styling yang profesional

### 2. Content Structure
- Ringkasan laporan
- Daftar guru tidak aktif
- Daftar siswa tidak aktif
- Rekomendasi tindakan
- Link ke dashboard admin

### 3. Conditional Display
- Menampilkan pesan khusus jika tidak ada pengguna tidak aktif
- Menampilkan informasi terakhir aktivitas jika tersedia

## Logging

### Success Logs
```
Inactive user notification sent to admin: admin@school.com. Teachers: 3, Students: 5
Inactive user notification job completed. (Inactive days: 5)
```

### No Users Log
```
No inactive users found. No notification sent to admin.
```

### Error Logs
```
Failed to send inactive user notification to admin: [error message]
```

## Benefits

### 1. Centralized Monitoring
- Admin mendapat laporan lengkap dalam satu email
- Mudah untuk monitoring dan follow-up

### 2. Proactive Management
- Admin dapat mengambil tindakan preventif
- Identifikasi masalah lebih cepat

### 3. Comprehensive View
- Melihat status guru dan siswa sekaligus
- Informasi detail untuk setiap pengguna

## Requirements

- Model `User` dengan relasi role
- Field `last_activity_at` pada tabel `users`
- Konfigurasi email yang valid di `.env`
- Setting `teacher_inactive_days` di database

## Migration from Old System

### Files Removed
- `app/Jobs/SendInactiveTeacherNotificationJob.php` (old)
- `app/Mail/InactiveTeacherNotificationMail.php` (old)
- `resources/views/emails/inactive-teacher-notification.blade.php` (old)

### Files Added
- `app/Jobs/SendInactiveUserNotificationToAdminJob.php`
- `app/Mail/InactiveUserNotificationToAdminMail.php`
- `resources/views/emails/inactive-user-notification-to-admin.blade.php`

### Files Modified
- `app/Console/Commands/SendInactiveUserNotificationCommand.php` (renamed and updated)
- `app/Console/Kernel.php` (updated command name)

## Testing

### Test Command
```bash
# Test manual execution
php artisan users:send-inactive-notification

# Check logs
tail -f storage/logs/laravel.log
```

### Test Email
Pastikan konfigurasi email admin sudah benar di `.env`:
```env
MAIL_ADMIN_EMAIL=admin@school.com
```
