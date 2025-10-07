# Teacher Inactive Days Setting

## Overview
Setting baru untuk mengatur berapa hari guru akan diingatkan ketika tidak login ke sistem.

## Setting Configuration

### Database Setting
- **Group**: General
- **Options**: teacher_inactive_days
- **Label**: Teacher Inactive Days
- **Default Value**: 5
- **Type**: Integer

### Setting Location
Setting ini akan muncul di halaman Settings > General Settings dan dapat diubah oleh administrator.

## Implementation Details

### 1. Database Seeder
Setting ditambahkan melalui `SettingSeeder.php`:
```php
[
    'groups' => 'General',
    'options' => 'teacher_inactive_days',
    'label' => 'Teacher Inactive Days',
    'value' => '5',
    'is_default' => true,
    'created_at' => Carbon::now(),
    'updated_at' => Carbon::now()
],
```

### 2. Job Logic Update
`SendInactiveTeacherNotificationJob.php` sekarang membaca setting dari database:
```php
// Get inactive days setting from database
$inactiveDays = Setting::where('options', 'teacher_inactive_days')->first();
$days = $inactiveDays ? (int)$inactiveDays->value : 5; // Default to 5 days if setting not found

// Get teachers who haven't logged in for specified days
$inactiveDate = Carbon::now()->subDays($days);
```

### 3. Email Template Update
Email template sekarang menggunakan variabel dinamis:
- Subject: "Pengingat: Anda Belum Login Selama {X} Hari"
- Content: Menampilkan jumlah hari yang dikonfigurasi

### 4. Mail Class Update
`InactiveTeacherNotificationMail.php` membaca setting dan mengirim ke template:
```php
// Get inactive days setting from database
$inactiveDays = \App\Models\Setting::where('options', 'teacher_inactive_days')->first();
$days = $inactiveDays ? (int)$inactiveDays->value : 5;

return $this->subject("Pengingat: Anda Belum Login Selama {$days} Hari")
```

## Usage

### 1. Access Settings
1. Login sebagai Administrator
2. Navigate ke Settings > General Settings
3. Cari "Teacher Inactive Days"
4. Klik edit untuk mengubah nilai

### 2. Change Setting Value
1. Klik tombol edit pada "Teacher Inactive Days"
2. Ubah nilai (contoh: 3, 7, 10, dll)
3. Submit perubahan
4. Setting akan langsung berlaku untuk job selanjutnya

### 3. Test Setting
```bash
# Test command dengan setting baru
php artisan teachers:send-inactive-notification

# Check logs untuk melihat setting yang digunakan
tail -f storage/logs/laravel.log
```

## Benefits

### 1. Flexibility
- Administrator dapat mengubah jumlah hari tanpa mengubah kode
- Setting dapat disesuaikan dengan kebutuhan sekolah

### 2. Dynamic Email Content
- Subject email menampilkan jumlah hari yang dikonfigurasi
- Content email menyesuaikan dengan setting

### 3. Easy Management
- Setting terintegrasi dengan sistem settings yang sudah ada
- Tidak perlu restart server untuk perubahan setting

## Default Values

### If Setting Not Found
- Default: 5 hari
- Fallback: 5 hari jika setting tidak ditemukan

### Recommended Values
- **3 hari**: Untuk sekolah dengan aktivitas tinggi
- **5 hari**: Default yang seimbang
- **7 hari**: Untuk sekolah dengan aktivitas rendah
- **10 hari**: Untuk periode libur panjang

## Monitoring

### Log Information
Job akan mencatat setting yang digunakan:
```
Inactive teacher notification job completed. Sent to X users. (Inactive days: 5)
```

### Email Subject
Subject email akan menampilkan setting yang aktif:
```
Pengingat: Anda Belum Login Selama 5 Hari
```

## Troubleshooting

### Setting Not Applied
1. Pastikan seeder sudah dijalankan: `php artisan db:seed --class=SettingSeeder`
2. Periksa database: `SELECT * FROM settings WHERE options = 'teacher_inactive_days'`
3. Restart queue worker jika diperlukan

### Email Not Sending
1. Periksa konfigurasi email di `.env`
2. Pastikan queue worker berjalan
3. Check logs untuk error messages

### Setting Not Visible
1. Pastikan user memiliki permission `update-settings`
2. Periksa apakah setting sudah ada di database
3. Clear cache jika diperlukan: `php artisan config:clear`
