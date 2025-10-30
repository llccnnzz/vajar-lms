<?php

namespace App\Imports;

use App\Models\QuizQuestion;
use App\Models\QuizQuestionOption;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

class QuizQuestionImport implements ToCollection, WithHeadingRow, WithValidation
{
    protected $quiz;
    protected $errors = [];
    protected $successCount = 0;

    public function __construct($quiz)
    {
        $this->quiz = $quiz;
    }

    public function collection(Collection $rows)
    {
        Log::info('Quiz Question Import - Processing rows', [
            'total_rows' => $rows->count(),
            'first_row' => $rows->first()
        ]);

        $this->successCount = 0;
        $this->errors = [];

        // First, validate all data before importing any
        $validationErrors = [];
        foreach ($rows as $index => $row) {
            // Skip completely empty rows
            if ($this->isRowEmpty($row)) {
                continue;
            }
            try {
                Log::info('Validating row', [
                    'row_number' => $index + 2,
                    'row_data' => $row->toArray()
                ]);

                $this->validateQuestionData($row, $index + 2);
            } catch (\Exception $e) {
                Log::error('Row validation error', [
                    'row_number' => $index + 2,
                    'error' => $e->getMessage(),
                    'row_data' => $row->toArray()
                ]);
                $validationErrors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
            }
        }

        // If there are any validation errors, don't import anything
        if (!empty($validationErrors)) {
            $this->errors = $validationErrors;
            throw new \Exception("Validasi gagal. Tidak ada data yang diimport: " . implode('; ', $validationErrors));
        }

        // If all data is valid, import everything using database transaction
        DB::transaction(function () use ($rows) {
            foreach ($rows as $index => $row) {
                // Skip completely empty rows
                if ($this->isRowEmpty($row)) {
                    continue;
                }
                Log::info('Importing row', [
                    'row_number' => $index + 2,
                    'row_data' => $row->toArray()
                ]);

                $this->importQuestion($row, $index + 2);
                $this->successCount++;
            }
        });
    }

    protected function isRowEmpty($row): bool
    {
        // Consider a row empty if all values are null/empty string/whitespace
        $values = is_array($row) ? $row : $row->toArray();
        foreach ($values as $value) {
            if (!is_null($value) && trim((string) $value) !== '') {
                return false;
            }
        }
        return true;
    }

    protected function validateQuestionData($row, $rowNumber)
    {
        // Map Indonesian headers to English field names
        $questionType = $row['tipe_pertanyaan'] ?? $row['question_type'] ?? '';
        $questionText = $row['teks_pertanyaan'] ?? $row['question_text'] ?? '';

        // Validate required fields
        if (empty($questionType) || empty($questionText)) {
            throw new \Exception("Tipe Pertanyaan dan Teks Pertanyaan harus diisi");
        }

        // Validate question type
        $questionTypeInput = trim($questionType);

        // Normalize question type (support both English and Indonesian)
        $questionType = '';
        $inputLower = strtolower($questionTypeInput);

        if (in_array($inputLower, ['multiple choice', 'multiple_choice', 'pilihan ganda'])) {
            $questionType = 'multiple_choice';
        } elseif (in_array($inputLower, ['multiple select', 'multiple_select', 'pilihan ganda asosisasi', 'pilihan ganda asosiasi'])) {
            $questionType = 'multiple_select';
        } elseif (in_array($inputLower, ['essay', 'esai'])) {
            $questionType = 'essay';
        } else {
            throw new \Exception("Tipe pertanyaan tidak valid. Harus 'Pilihan Ganda', 'Pilihan Ganda Asosisasi', atau 'Esai'");
        }

        $points = $row['poin'] ?? $row['points'] ?? 1;
        $isActive = $row['status_aktif'] ?? $row['is_active'] ?? 1;

        // Validate points
        if (!is_numeric($points) || $points < 0.01) {
            throw new \Exception("Poin harus berupa angka dan minimal 0.01");
        }

        // Validate is_active
        if (!in_array($isActive, [0, 1, '0', '1'])) {
            throw new \Exception("Status Aktif harus 0 atau 1");
        }

        // Validate options for multiple choice and multiple select questions
        if (in_array($questionType, ['multiple_choice', 'multiple_select'])) {
            $this->validateOptions($row, $rowNumber, $questionType);
        }
    }

    protected function validateOptions($row, $rowNumber, $questionType)
    {
        $options = [
            ['text' => $row['opsi_a'] ?? $row['option_a'] ?? '', 'is_correct' => false],
            ['text' => $row['opsi_b'] ?? $row['option_b'] ?? '', 'is_correct' => false],
            ['text' => $row['opsi_c'] ?? $row['option_c'] ?? '', 'is_correct' => false],
            ['text' => $row['opsi_d'] ?? $row['option_d'] ?? '', 'is_correct' => false],
        ];

        // Validate that we have at least 2 options (either text or image)
        $validOptions = array_filter($options, function($option) {
            return !empty($option['text']) || !empty($option['image']);
        });

        if (count($validOptions) < 2) {
            throw new \Exception("Pertanyaan pilihan ganda harus memiliki minimal 2 opsi (teks atau gambar)");
        }

        // Get and clean correct answer(s)
        $correctAnswerRaw = $row['jawaban_benar'] ?? $row['correct_answer'] ?? '';

        // Strip whitespaces, quotes, and other common characters
        $correctAnswerCleaned = preg_replace('/[\s"\'\x{00A0}\x{200B}-\x{200D}\x{FEFF}]/u', '', $correctAnswerRaw);
        $correctAnswerCleaned = strtoupper($correctAnswerCleaned);

        $validAnswers = ['A', 'B', 'C', 'D'];

        if ($questionType === 'multiple_select') {
            // For multiple select, support format: A,B,C or A, B, C
            $correctAnswers = array_map('trim', explode(',', $correctAnswerCleaned));
            $correctAnswers = array_filter($correctAnswers); // Remove empty values

            if (empty($correctAnswers)) {
                throw new \Exception("Jawaban benar harus diisi untuk pilihan ganda asosisasi (format: A,B,C)");
            }

            // Validate each answer
            foreach ($correctAnswers as $answer) {
                if (!in_array($answer, $validAnswers)) {
                    throw new \Exception("Jawaban benar harus kombinasi dari A, B, C, atau D (format: A,B,C)");
                }

                $correctIndex = array_search($answer, $validAnswers);
                if (!isset($options[$correctIndex]) || (empty($options[$correctIndex]['text']) && empty($options[$correctIndex]['image']))) {
                    throw new \Exception("Opsi jawaban benar '{$answer}' kosong atau tidak valid");
                }
            }

            if (count($correctAnswers) < 1) {
                throw new \Exception("Pilihan ganda asosisasi harus memiliki minimal 1 jawaban benar");
            }
        } else {
            // For single choice (multiple_choice)
            if (!in_array($correctAnswerCleaned, $validAnswers)) {
                throw new \Exception("Jawaban benar harus A, B, C, atau D");
            }

            $correctIndex = array_search($correctAnswerCleaned, $validAnswers);
            if (!isset($options[$correctIndex]) || (empty($options[$correctIndex]['text']) && empty($options[$correctIndex]['image']))) {
                throw new \Exception("Opsi jawaban benar kosong atau tidak valid");
            }
        }
    }

    protected function importQuestion($row, $rowNumber)
    {
        // Map Indonesian headers to English field names
        $questionType = $row['tipe_pertanyaan'] ?? $row['question_type'] ?? '';
        $questionText = $row['teks_pertanyaan'] ?? $row['question_text'] ?? '';

        // Validate required fields
        if (empty($questionType) || empty($questionText)) {
            throw new \Exception("Tipe Pertanyaan dan Teks Pertanyaan harus diisi");
        }

        // Validate question type
        $questionTypeInput = trim($questionType);

        // Normalize question type (support both English and Indonesian)
        $questionType = '';
        $inputLower = strtolower($questionTypeInput);

        if (in_array($inputLower, ['multiple choice', 'multiple_choice', 'pilihan ganda'])) {
            $questionType = 'multiple_choice';
        } elseif (in_array($inputLower, ['multiple select', 'multiple_select', 'pilihan ganda asosisasi', 'pilihan ganda asosiasi'])) {
            $questionType = 'multiple_select';
        } elseif (in_array($inputLower, ['essay', 'esai'])) {
            $questionType = 'essay';
        } else {
            throw new \Exception("Tipe pertanyaan tidak valid. Harus 'Pilihan Ganda', 'Pilihan Ganda Asosisasi', atau 'Esai'");
        }

        $points = $row['poin'] ?? $row['points'] ?? 1;
        $isActive = $row['status_aktif'] ?? $row['is_active'] ?? 1;

        // Create question
        $question = $this->quiz->questions()->create([
            'question_text' => $questionText,
            'question_type' => $questionType,
            'points' => $points,
            'is_active' => $isActive,
            'order_index' => $this->quiz->questions()->count() + 1
        ]);

        // Create options for multiple choice and multiple select questions
        if (in_array($questionType, ['multiple_choice', 'multiple_select'])) {
            $this->createOptions($question, $row, $rowNumber, $questionType);
        }
    }

    protected function createOptions($question, $row, $rowNumber, $questionType)
    {
        $options = [
            ['text' => $row['opsi_a'] ?? $row['option_a'] ?? '', 'is_correct' => false],
            ['text' => $row['opsi_b'] ?? $row['option_b'] ?? '', 'is_correct' => false],
            ['text' => $row['opsi_c'] ?? $row['option_c'] ?? '', 'is_correct' => false],
            ['text' => $row['opsi_d'] ?? $row['option_d'] ?? '', 'is_correct' => false],
        ];

        // Validate that we have at least 2 options (either text or image)
        $validOptions = array_filter($options, function($option) {
            return !empty($option['text']) || !empty($option['image']);
        });

        if (count($validOptions) < 2) {
            throw new \Exception("Pertanyaan pilihan ganda harus memiliki minimal 2 opsi (teks atau gambar)");
        }

        // Get and clean correct answer(s)
        $correctAnswerRaw = $row['jawaban_benar'] ?? $row['correct_answer'] ?? '';

        // Strip whitespaces, quotes, and other common characters
        $correctAnswerCleaned = preg_replace('/[\s"\'\x{00A0}\x{200B}-\x{200D}\x{FEFF}]/u', '', $correctAnswerRaw);
        $correctAnswerCleaned = strtoupper($correctAnswerCleaned);

        $validAnswers = ['A', 'B', 'C', 'D'];

        if ($questionType === 'multiple_select') {
            // For multiple select, parse comma-separated answers: A,B,C
            $correctAnswers = array_map('trim', explode(',', $correctAnswerCleaned));
            $correctAnswers = array_filter($correctAnswers); // Remove empty values

            // Mark multiple options as correct
            foreach ($correctAnswers as $answer) {
                $correctIndex = array_search($answer, $validAnswers);
                if (isset($options[$correctIndex]) && (!empty($options[$correctIndex]['text']) || !empty($options[$correctIndex]['image']))) {
                    $options[$correctIndex]['is_correct'] = true;
                }
            }
        } else {
            // For single choice (multiple_choice)
            $correctIndex = array_search($correctAnswerCleaned, $validAnswers);
            if (isset($options[$correctIndex]) && (!empty($options[$correctIndex]['text']) || !empty($options[$correctIndex]['image']))) {
                $options[$correctIndex]['is_correct'] = true;
            } else {
                throw new \Exception("Opsi jawaban benar kosong atau tidak valid");
            }
        }

        // Create options
        foreach ($options as $index => $option) {
            if (!empty($option['text']) || !empty($option['image'])) {
                $question->options()->create([
                    'option_text' => $option['text'] ?? null,
                    'option_image' => $option['image'] ?? null,
                    'is_correct' => $option['is_correct'],
                    'order_index' => $index
                ]);
            }
        }
    }

    public function rules(): array
    {
        return [
            // Support both English and Indonesian field names
            '*.tipe_pertanyaan' => ['nullable', Rule::in([
                'Multiple Choice', 'Multiple Select', 'Essay',
                'multiple_choice', 'multiple_select', 'essay',
                'Multiple choice', 'Pilihan Ganda', 'Pilihan Ganda Asosisasi', 'Esai',
                'pilihan ganda', 'pilihan ganda asosisasi', 'pilihan ganda asosiasi', 'esai'
            ])],
            '*.question_type' => ['nullable', Rule::in([
                'Multiple Choice', 'Multiple Select', 'Essay',
                'multiple_choice', 'multiple_select', 'essay',
                'Multiple choice', 'Pilihan Ganda', 'Pilihan Ganda Asosisasi', 'Esai',
                'pilihan ganda', 'pilihan ganda asosisasi', 'pilihan ganda asosiasi', 'esai'
            ])],
            '*.teks_pertanyaan' => 'nullable|string|max:1000',
            '*.question_text' => 'nullable|string|max:1000',
            '*.poin' => 'nullable|numeric|min:0.01',
            '*.points' => 'nullable|numeric|min:0.01',
            '*.status_aktif' => 'nullable|in:0,1',
            '*.is_active' => 'nullable|in:0,1',
            '*.opsi_a' => 'nullable|max:500',
            '*.option_a' => 'nullable|max:500',
            '*.opsi_b' => 'nullable|max:500',
            '*.option_b' => 'nullable|max:500',
            '*.opsi_c' => 'nullable|max:500',
            '*.option_c' => 'nullable|max:500',
            '*.opsi_d' => 'nullable|max:500',
            '*.option_d' => 'nullable|max:500',
            '*.jawaban_benar' => 'nullable|string|max:50',
            '*.correct_answer' => 'nullable|string|max:50',
        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.question_type.required' => 'Tipe Pertanyaan harus diisi',
            '*.question_type.in' => 'Tipe Pertanyaan harus "Pilihan Ganda", "Pilihan Ganda Asosisasi", atau "Esai"',
            '*.question_text.required' => 'Teks Pertanyaan harus diisi',
            '*.question_text.max' => 'Teks Pertanyaan tidak boleh lebih dari 1000 karakter',
            '*.points.numeric' => 'Poin harus berupa angka',
            '*.points.min' => 'Poin minimal 0.01',
            '*.is_active.in' => 'Status Aktif harus 0 atau 1',
            '*.option_a.max' => 'Opsi A tidak boleh lebih dari 500 karakter',
            '*.option_b.max' => 'Opsi B tidak boleh lebih dari 500 karakter',
            '*.option_c.max' => 'Opsi C tidak boleh lebih dari 500 karakter',
            '*.option_d.max' => 'Opsi D tidak boleh lebih dari 500 karakter',
            '*.correct_answer.in' => 'Jawaban Benar harus A, B, C, atau D (atau kombinasi: A,B,C untuk Pilihan Ganda Asosisasi)',
        ];
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function getSuccessCount()
    {
        return $this->successCount;
    }
}
