# Inactive Teacher Notification System

## Overview
Sistem notifikasi otomatis untuk mengirim email kepada guru yang tidak login selama 5 hari.

## Components

### 1. Job Class
- **File**: `app/Jobs/SendInactiveTeacherNotificationJob.php`
- **Function**: Mencari guru yang tidak login selama 5 hari dan mengirim email notifikasi

### 2. Mail Class
- **File**: `app/Mail/InactiveTeacherNotificationMail.php`
- **Function**: Mengatur template dan data email notifikasi

### 3. Email Template
- **File**: `resources/views/emails/inactive-teacher-notification.blade.php`
- **Function**: Template HTML untuk email notifikasi

### 4. Artisan Command
- **File**: `app/Console/Commands/SendInactiveTeacherNotificationCommand.php`
- **Command**: `php artisan teachers:send-inactive-notification`

### 5. Scheduler Configuration
- **File**: `app/Console/Kernel.php`
- **Schedule**: Harian pukul 09:00 WIB

## Usage

### Manual Execution
```bash
php artisan teachers:send-inactive-notification
```

### Automatic Execution
Scheduler akan menjalankan command ini setiap hari pukul 09:00 WIB.

### Queue Configuration
Pastikan queue worker berjalan untuk memproses job:
```bash
php artisan queue:work
```

## Requirements
- Model `Teacher` dengan relasi ke `User`
- Field `last_login_at` pada tabel `users`
- Konfigurasi email yang valid di `.env`

## Notes
- Job akan mencari guru dengan `last_login_at` < 5 hari atau `null`
- Email dikirim ke alamat email yang terdaftar di tabel `users`
- Log aktivitas tersimpan di `storage/logs/laravel.log`
