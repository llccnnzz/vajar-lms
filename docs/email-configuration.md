# Email Configuration untuk Inactive Teacher Notification

## Konfigurasi .env yang Diperlukan

Tambahkan konfigurasi berikut ke file `.env`:

```env
# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="E-Learning App"
```

## Alternatif Konfigurasi Email

### 1. Gmail SMTP
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-gmail@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-gmail@gmail.com
MAIL_FROM_NAME="E-Learning App"
```

### 2. Mailtrap (untuk testing)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=test@mailtrap.io
MAIL_FROM_NAME="E-Learning App"
```

### 3. Log Driver (untuk development)
```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@elearning-app.com
MAIL_FROM_NAME="E-Learning App"
```

## Testing Email Configuration

### 1. Test dengan Log Driver
Set `MAIL_MAILER=log` untuk melihat email di `storage/logs/laravel.log`

### 2. Test dengan Mailtrap
Gunakan Mailtrap untuk testing tanpa mengirim email nyata

### 3. Test dengan Gmail
Pastikan menggunakan App Password, bukan password biasa

## Troubleshooting

### Error: "Cannot send message without a sender address"
- Pastikan `MAIL_FROM_ADDRESS` dan `MAIL_FROM_NAME` sudah dikonfigurasi
- Restart server setelah mengubah konfigurasi

### Error: "Connection could not be established"
- Periksa `MAIL_HOST` dan `MAIL_PORT`
- Pastikan koneksi internet stabil
- Periksa firewall settings

### Error: "Authentication failed"
- Periksa `MAIL_USERNAME` dan `MAIL_PASSWORD`
- Untuk Gmail, gunakan App Password
- Pastikan 2FA diaktifkan untuk Gmail

## Command untuk Test

```bash
# Test command
php artisan teachers:send-inactive-notification

# Check logs
tail -f storage/logs/laravel.log
```
