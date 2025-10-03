# Quiz Import Debug Guide

## Error: "The given data was invalid"

### Possible Causes & Solutions

#### 1. **Template Format Issues**
**Problem**: Template yang didownload tidak sesuai dengan format yang diharapkan

**Debug Steps**:
1. **Test Template Data**:
   ```
   GET /teacher/classroom/{course}/quizzes/{quiz}/questions/debug-template
   ```
   
   Response akan menampilkan data template yang dihasilkan
   ```

2. **Check Template Headers**:
   - Pastikan header Excel sesuai dengan yang diharapkan
   - Headers harus: `Tipe Pertanyaan`, `Teks Pertanyaan`, `Opsi A`, dll.

#### 2. **Excel File Format Issues**
**Problem**: File Excel yang diupload tidak sesuai format

**Debug Steps**:
1. **Check File Format**:
   - Pastikan file adalah `.xlsx` atau `.xls`
   - Bukan CSV atau format lain
   - File tidak corrupt

2. **Check File Content**:
   - Buka file Excel
   - Pastikan ada data di baris 2 dan seterusnya
   - Pastikan tidak ada merged cells

#### 3. **Data Validation Issues**
**Problem**: Data di Excel tidak sesuai dengan validation rules

**Debug Steps**:
1. **Check Required Fields**:
   - `Tipe Pertanyaan`: Harus "Pilihan Ganda" atau "Esai"
   - `Teks Pertanyaan`: Harus diisi
   - `Poin`: Harus angka (minimal 0.01)

2. **Check Data Types**:
   - `Poin`: Harus berupa angka, bukan teks
   - `Status Aktif`: Harus 0 atau 1
   - `Jawaban Benar`: Harus A, B, C, atau D

#### 4. **Laravel Excel Issues**
**Problem**: Masalah dengan Laravel Excel package

**Debug Steps**:
1. **Check Package Installation**:
   ```bash
   composer show maatwebsite/excel
   ```

2. **Check PHP Memory**:
   ```php
   // di .env
   MEMORY_LIMIT=512M
   ```

3. **Check File Permissions**:
   ```bash
   chmod -R 755 storage/
   chmod -R 755 bootstrap/cache/
   ```

### Debug Commands

#### 1. **Test Template Generation**
```bash
# Test template download
curl -X GET "http://your-app.com/teacher/classroom/{course}/quizzes/{quiz}/questions/import-template"
```

#### 2. **Check Logs**
```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Filter quiz import logs
grep "Quiz Question Import" storage/logs/laravel.log
```

#### 3. **Test Import with Debug**
1. Download template
2. Fill with sample data
3. Upload and check logs for detailed error messages

### Common Solutions

#### 1. **Clear Cache**
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

#### 2. **Reinstall Excel Package**
```bash
composer remove maatwebsite/excel
composer require maatwebsite/excel
```

#### 3. **Check PHP Extensions**
```bash
php -m | grep -E "(zip|xml|mbstring)"
```

### Template Validation Checklist

#### ✅ **Correct Template Format**:
```
Tipe Pertanyaan | Teks Pertanyaan | Opsi A | Opsi B | Opsi C | Opsi D | Jawaban Benar | Poin | Status Aktif
Pilihan Ganda   | Apa ibu kota... | Jakarta| Bandung| Surabaya| Medan  | A              | 10   | 1
```

#### ❌ **Common Mistakes**:
```
# Wrong headers
Question Type | Question Text | Option A | ...

# Wrong data types
Poin: "sepuluh" (should be 10)
Status Aktif: "ya" (should be 1)

# Missing required fields
Tipe Pertanyaan: "" (should be "Pilihan Ganda")
Teks Pertanyaan: "" (should have text)
```

### Error Messages Reference

| Error Message | Cause | Solution |
|---------------|-------|----------|
| "The given data was invalid" | Validation failed | Check data format |
| "Tipe pertanyaan tidak valid" | Wrong question type | Use "Pilihan Ganda" or "Esai" |
| "Teks Pertanyaan harus diisi" | Empty question text | Fill question text |
| "Poin minimal 0.01" | Invalid points | Use numeric value ≥ 0.01 |
| "Jawaban Benar harus A, B, C, atau D" | Wrong correct answer | Use A, B, C, or D |

### Support

If issues persist:

1. **Check Laravel Logs**: `storage/logs/laravel.log`
2. **Test with Debug Route**: Use debug template route
3. **Verify Template**: Download fresh template
4. **Check File Format**: Ensure proper Excel format
5. **Contact Support**: Provide error logs and sample file
