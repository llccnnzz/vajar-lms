# Video Course Progress Enhancement

## Overview
Fitur ini menambahkan kemampuan untuk mengatur minimal menit menonton video course, sehingga progress dapat dihitung dengan lebih akurat berdasarkan waktu yang ditentukan oleh guru.

## Fitur yang Ditambahkan

### 1. Database Schema
- **Migration**: `2025_10_04_194333_add_minimal_minutes_to_video_course_details_table.php`
- **Kolom Baru**: `minimal_minutes` (nullable integer) di tabel `video_course_details`
- **Deskripsi**: Menyimpan minimal menit yang diperlukan untuk menyelesaikan video

### 2. Model Updates

#### VideoCourseDetail Model
- **Fillable**: Menambahkan `minimal_minutes` ke fillable array
- **Casts**: `minimal_minutes` sebagai integer
- **Method Baru**:
  - `calculateProgressPercentage($timeWatchedSeconds)`: Menghitung persentase progress berdasarkan minimal_minutes
  - `isCompleted($timeWatchedSeconds)`: Mengecek apakah video sudah selesai berdasarkan minimal_minutes

#### VideoCourseProgress Model
- **Update Method**: `updateProgress()` sekarang menggunakan method dari VideoCourseDetail untuk perhitungan yang lebih akurat

### 3. Controller Updates

#### TeachingMaterialController
- **storeVideoCourseDetail()**: Menambahkan validasi dan handling untuk `minimal_minutes`
- **updateVideoCourseDetail()**: Menambahkan validasi dan handling untuk `minimal_minutes`
- **Validasi**: `minimal_minutes` nullable, integer, min:1, max:999

### 4. Form Updates

#### Teacher Form (video_course_detail.blade.php)
- **Field Baru**: Input untuk minimal menit menonton
- **Validasi**: Number input dengan min=1, max=999
- **Helper Text**: Penjelasan bahwa field ini opsional
- **Placeholder**: Contoh penggunaan

### 5. JavaScript Updates

#### mod_student_video_course_detail.js
- **Progress Tracking**: Interval tracking dipercepat dari 10 detik menjadi 5 detik
- **Notification System**: Menambahkan notifikasi saat video selesai
- **Error Handling**: Menambahkan error handling yang lebih baik
- **UI Feedback**: Notifikasi sukses/error untuk user experience yang lebih baik

## Cara Penggunaan

### Untuk Guru
1. Saat membuat/editing video course detail
2. Isi field "Minimal Menit Menonton" (opsional)
3. Jika diisi, progress akan dihitung berdasarkan waktu yang ditentukan
4. Jika dikosongkan, progress akan menggunakan estimasi default (10 menit)

### Untuk Siswa
1. Progress tracking otomatis berjalan setiap 5 detik
2. Progress bar akan update secara real-time
3. Notifikasi akan muncul saat video selesai
4. Progress completion berdasarkan minimal_minutes yang ditetapkan guru

## Perhitungan Progress

### Dengan minimal_minutes
```
progress_percentage = (time_watched_seconds / (minimal_minutes * 60)) * 100
is_completed = time_watched_seconds >= (minimal_minutes * 60)
```

### Tanpa minimal_minutes (default)
```
progress_percentage = (time_watched_seconds / 60) * 1.25
is_completed = time_watched_seconds >= (10 * 60 * 0.8) // 80% dari 10 menit
```

## Benefits

1. **Fleksibilitas**: Guru dapat menentukan sendiri minimal waktu menonton
2. **Akurasi**: Progress calculation yang lebih tepat
3. **User Experience**: Notifikasi dan feedback yang lebih baik
4. **Backward Compatibility**: Video lama tetap berfungsi dengan estimasi default
5. **Optional**: Field minimal_minutes bersifat opsional

## Technical Notes

- Migration sudah dijalankan
- Model relationships tetap sama
- API endpoints tidak berubah
- JavaScript tracking interval dipercepat untuk akurasi lebih baik
- Error handling ditingkatkan untuk debugging yang lebih mudah
