# Quiz Questions Import Feature

## Overview
Fitur import Excel untuk pertanyaan quiz memungkinkan guru untuk mengimpor pertanyaan dalam jumlah besar sekaligus menggunakan file Excel.

## Features
- **Template Excel**: Template yang dapat didownload dengan format yang sudah ditentukan
- **Import Validation**: Validasi data sebelum disimpan ke database
- **Error Handling**: Menampilkan error detail untuk setiap baris yang bermasalah
- **Multiple Question Types**: Mendukung Multiple Choice dan Essay
- **Bulk Import**: Dapat mengimpor banyak pertanyaan sekaligus

## File Structure

### Export Template
- **File**: `app/Exports/QuizQuestionImportTemplate.php`
- **Purpose**: Generate Excel template untuk import
- **Features**: 
  - Header dengan styling
  - Sample data untuk referensi
  - Column width optimization

### Import Class
- **File**: `app/Imports/QuizQuestionImport.php`
- **Purpose**: Handle import logic dan validation
- **Features**:
  - Data validation
  - Error collection
  - Success counting
  - Option creation untuk multiple choice

### Controller Methods
- **File**: `app/Http/Controllers/Classroom/Quiz/QuizQuestionController.php`
- **Methods**:
  - `downloadTemplate()`: Download Excel template
  - `import()`: Process import file

## Excel Template Format

### Columns
1. **Question Type** (Required)
   - Values: "Multiple Choice" or "Essay"
   
2. **Question Text** (Required)
   - Maximum: 1000 characters
   
3. **Option A** (Optional for Multiple Choice)
   - Maximum: 500 characters
   
4. **Option B** (Optional for Multiple Choice)
   - Maximum: 500 characters
   
5. **Option C** (Optional for Multiple Choice)
   - Maximum: 500 characters
   
6. **Option D** (Optional for Multiple Choice)
   - Maximum: 500 characters
   
7. **Correct Answer** (Required for Multiple Choice)
   - Values: A, B, C, or D
   
8. **Points** (Required)
   - Minimum: 0.01
   
9. **Is Active** (Optional)
   - Values: 0 or 1 (default: 1)

### Sample Data
```excel
Question Type | Question Text | Option A | Option B | Option C | Option D | Correct Answer | Points | Is Active
Multiple Choice | What is the capital of Indonesia? | Jakarta | Bandung | Surabaya | Medan | A | 10 | 1
Essay | Explain the concept of OOP. | | | | | | 20 | 1
```

## Routes
```php
// Download template
GET /teacher/classroom/{course}/quizzes/{quiz}/questions/import-template

// Import questions
POST /teacher/classroom/{course}/quizzes/{quiz}/questions/import
```

## Usage Instructions

### For Teachers:
1. **Download Template**:
   - Klik tombol "Template" di halaman quiz
   - Download file Excel template

2. **Fill Template**:
   - Isi data pertanyaan sesuai format
   - Untuk Multiple Choice: isi semua opsi dan correct answer
   - Untuk Essay: kosongkan kolom opsi

3. **Import Questions**:
   - Klik tombol "Import Excel"
   - Upload file Excel yang sudah diisi
   - Klik "Import Pertanyaan"

### Validation Rules:
- **Question Type**: Harus "Multiple Choice" atau "Essay"
- **Question Text**: Wajib diisi, maksimal 1000 karakter
- **Points**: Harus angka, minimal 0.01
- **Multiple Choice**: Minimal 2 opsi, correct answer harus A/B/C/D
- **File Size**: Maksimal 10MB

## Error Handling
- **Row-level errors**: Ditampilkan per baris yang bermasalah
- **Success count**: Jumlah pertanyaan berhasil diimpor
- **Error details**: Pesan error spesifik untuk setiap masalah

## Technical Notes
- **File Support**: .xlsx, .xls
- **Memory Limit**: 10MB maximum file size
- **Validation**: Server-side validation dengan Laravel Excel
- **Database**: Menggunakan transaction untuk data integrity
- **Permissions**: Memerlukan `create-quiz-question` permission

## Future Enhancements
- [ ] Support untuk image upload dalam Excel
- [ ] Batch processing untuk file besar
- [ ] Preview sebelum import
- [ ] Export existing questions ke Excel
- [ ] Support untuk question categories
