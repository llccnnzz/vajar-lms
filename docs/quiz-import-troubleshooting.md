# Quiz Import Troubleshooting Guide

## Common Import Errors & Solutions

### 1. "Tipe pertanyaan tidak valid" Error

**Error Message:**
```
Row X: Tipe pertanyaan tidak valid. Harus 'Pilihan Ganda' atau 'Esai'
```

**Cause:** 
- Kolom Tipe Pertanyaan berisi nilai yang tidak valid
- Masalah case sensitivity
- Spasi atau karakter tambahan

**Solutions:**
1. **Periksa Nilai Tipe Pertanyaan:**
   - Gunakan tepat: `Pilihan Ganda` atau `Esai`
   - Tidak ada spasi tambahan sebelum/sesudah
   - Case sensitive - gunakan kapitalisasi yang tepat

2. **Contoh Valid:**
   ```
   ✅ Pilihan Ganda
   ✅ Esai
   ❌ pilihan ganda (lowercase)
   ❌ Pilihan_Ganda (underscore)
   ❌ Pilihan  Ganda (double space)
   ```

3. **Excel Tips:**
   - Use dropdown/validation in Excel
   - Copy-paste from template
   - Avoid manual typing

### 2. "Teks Pertanyaan harus diisi" Error

**Error Message:**
```
Row X: Teks Pertanyaan harus diisi
```

**Solutions:**
1. **Periksa cell kosong:**
   - Pastikan kolom Teks Pertanyaan tidak kosong
   - Hapus karakter tersembunyi
   - Periksa cell yang hanya berisi spasi

2. **Tips Excel:**
   - Gunakan fungsi `TRIM()` untuk membersihkan teks
   - Periksa merged cells
   - Pastikan tidak ada formula di cell teks

### 3. "Poin minimal 0.01" Error

**Error Message:**
```
Row X: Poin minimal 0.01
```

**Solutions:**
1. **Periksa Kolom Poin:**
   - Harus berupa angka (bukan teks)
   - Nilai minimum: 0.01
   - Tidak ada nilai negatif
   - Tidak ada cell kosong (gunakan default 1)

2. **Tips Excel:**
   - Format cell sebagai Number
   - Gunakan titik desimal (bukan koma)
   - Contoh: `10.5` bukan `10,5`

### 4. "Jawaban Benar harus A, B, C, atau D" Error

**Error Message:**
```
Row X: Jawaban Benar harus A, B, C, atau D
```

**Solutions:**
1. **Untuk Pertanyaan Pilihan Ganda:**
   - Gunakan tepat: `A`, `B`, `C`, atau `D`
   - Tidak lowercase: `a`, `b`, `c`, `d`
   - Tidak angka: `1`, `2`, `3`, `4`

2. **Untuk Pertanyaan Esai:**
   - Biarkan kolom Jawaban Benar kosong
   - Atau gunakan nilai apapun (akan diabaikan)

### 5. "Pertanyaan pilihan ganda harus memiliki minimal 2 opsi" Error

**Error Message:**
```
Row X: Pertanyaan pilihan ganda harus memiliki minimal 2 opsi
```

**Solutions:**
1. **Periksa Kolom Opsi:**
   - Pastikan minimal 2 opsi (A, B, C, D) terisi
   - Hapus cell kosong atau isi dengan teks
   - Periksa cell yang hanya berisi spasi

2. **Contoh Valid:**
   ```
   ✅ Opsi A: "Jakarta", Opsi B: "Bandung" (2 opsi)
   ✅ Opsi A: "A", Opsi B: "B", Opsi C: "C" (3 opsi)
   ❌ Opsi A: "Jakarta", Opsi B: "" (hanya 1 opsi)
   ❌ Opsi A: "", Opsi B: "" (tidak ada opsi)
   ```

3. **Tips Excel:**
   - Gunakan fungsi `TRIM()` untuk membersihkan teks
   - Periksa karakter tersembunyi
   - Pastikan tidak ada formula di cell opsi

### 6. File Upload Errors

**Error Message:**
```
Terjadi kesalahan saat mengimpor file
```

**Solutions:**
1. **File Format:**
   - Use `.xlsx` or `.xls` format
   - Maximum size: 10MB
   - No password protection

2. **Excel Version:**
   - Use Excel 2010 or newer
   - Avoid Excel Online (compatibility issues)
   - Save as Excel format, not CSV

### 7. Memory/Performance Issues

**Symptoms:**
- Import takes too long
- Server timeout
- Memory errors

**Solutions:**
1. **Reduce File Size:**
   - Split large files into smaller batches
   - Remove unnecessary formatting
   - Compress images (if any)

2. **Optimize Excel:**
   - Remove empty rows/columns
   - Use simple formatting
   - Avoid complex formulas

## Best Practices

### 1. Excel Preparation
```excel
# Good Format:
Question Type | Question Text | Option A | Option B | Option C | Option D | Correct Answer | Points | Is Active
Multiple Choice | What is...? | A | B | C | D | A | 10 | 1
Essay | Explain... | | | | | | 20 | 1

# Bad Format:
Question Type | Question Text | Option A | Option B | Option C | Option D | Correct Answer | Points | Is Active
multiple choice | What is...? | A | B | C | D | a | 10 | 1
Essay | | | | | | | 20 | 1
```

### 2. Data Validation
1. **Before Import:**
   - Download fresh template
   - Use exact format from template
   - Test with small batch first

2. **During Import:**
   - Check error messages carefully
   - Fix errors row by row
   - Re-import after corrections

### 3. Troubleshooting Steps
1. **Check Template:**
   - Download new template
   - Compare with your file
   - Use template as reference

2. **Validate Data:**
   - Check each column format
   - Verify required fields
   - Test with sample data

3. **Test Import:**
   - Start with 1-2 questions
   - Verify success
   - Scale up gradually

## Support

If you continue to experience issues:

1. **Check Error Details:**
   - Read error messages carefully
   - Note specific row numbers
   - Check column formats

2. **Contact Support:**
   - Provide error screenshots
   - Share sample Excel file
   - Include error details

3. **Alternative Methods:**
   - Use manual question creation
   - Split large imports
   - Use different Excel version
