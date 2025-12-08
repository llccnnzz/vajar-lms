<?php

namespace App\Http\Controllers\Classroom\Quiz;

use App\Exports\QuizQuestionImportTemplate;
use App\Http\Controllers\Controller;
use App\Http\Requests\QuizQuestionRequest;
use App\Imports\QuizQuestionImport;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class QuizQuestionController extends Controller
{
    public function store(QuizQuestionRequest $request, Course $course, Quiz $quiz)
    {
        $this->authorize('create-quiz-question');

        // Debug: Check what data is being sent
        Log::info('Quiz Question Data:', [
            'validated' => $request->validated(),
            'all' => $request->all()
        ]);

        // Filter only the fields that should be saved to quiz_questions table
        $questionData = $request->only([
            'question_text',
            'question_image',
            'question_type',
            'points',
            'order_index',
            'is_active'
        ]);

        // Remove any null or empty values that might cause issues
        $questionData = array_filter($questionData, function($value) {
            return $value !== null && $value !== '';
        });

        // Handle question image upload
        if ($request->hasFile('question_image')) {
            $filePicture = $request->file('question_image');
            $fileNameQuestion = 'quiz_questions_' . rand(0, 999999999);
            $fileNameQuestion .= '_' . rand(0, 9999999999) . '.' . $filePicture->getClientOriginalExtension();

            Storage::disk('public')->put('storages/quiz-questions/' . $fileNameQuestion, file_get_contents($filePicture));
            $questionData['question_image'] = $fileNameQuestion;
        }

        Log::info('Filtered Question Data:', $questionData);

        $question = $quiz->questions()->create($questionData);

        // Create options for multiple choice and multiple select questions
        if (in_array($request->question_type, ['multiple_choice', 'multiple_select'])) {
            foreach ($request->options as $index => $option) {
                // Only create option if it has text or image
                if (!empty($option['text']) || (isset($option['image']) && $option['image'] && $option['image']->isValid())) {
                    $optionData = [
                        'option_text' => $option['text'] ?? null,
                        'is_correct' => (bool) ($option['is_correct'] ?? false),
                        'order_index' => $index,
                    ];

                    // Handle option image upload
                    if (isset($option['image']) && $option['image'] && $option['image']->isValid()) {
                        $filePicture = $option['image'];
                        $fileNameOption = 'quiz_options_' . rand(0, 999999999);
                        $fileNameOption .= '_' . rand(0, 9999999999) . '.' . $filePicture->getClientOriginalExtension();

                        Storage::disk('public')->put('storages/quiz-options/' . $fileNameOption, file_get_contents($filePicture));
                        $optionData['option_image'] = $fileNameOption;
                    }

                    $question->options()->create($optionData);
                }
            }
        }

        return response()->json(['message' => 'Pertanyaan berhasil ditambahkan']);
    }

    public function getData(Course $course, Quiz $quiz, QuizQuestion $question)
    {
        $this->authorize('update-quiz-question');

        return response()->json([
            'question_type' => $question->question_type,
            'question_text' => $question->question_text,
            'question_image' => $question->question_image,
            'points' => $question->points,
            'is_active' => $question->is_active,
            'options' => $question->options->map(function($option) {
                return [
                    'text' => $option->option_text,
                    'is_correct' => $option->is_correct,
                    'image' => $option->option_image,
                ];
            })
        ]);
    }

    public function update(QuizQuestionRequest $request, Course $course, Quiz $quiz, QuizQuestion $question)
    {
        $this->authorize('update-quiz-question');

        // Filter only the fields that should be saved to quiz_questions table
        $questionData = $request->only([
            'question_text',
            'question_image',
            'question_type',
            'points',
            'order_index',
            'is_active'
        ]);

        // Remove any null or empty values that might cause issues
        $questionData = array_filter($questionData, function($value) {
            return $value !== null && $value !== '';
        });

        // Handle question image upload
        if ($request->hasFile('question_image')) {
            // Delete old image if exists
            if ($question->question_image && Storage::disk('public')->exists('storages/quiz-questions/' . $question->question_image)) {
                Storage::disk('public')->delete('storages/quiz-questions/' . $question->question_image);
            }

            $filePicture = $request->file('question_image');
            $fileNameQuestion = 'quiz_questions_' . rand(0, 999999999);
            $fileNameQuestion .= '_' . rand(0, 9999999999) . '.' . $filePicture->getClientOriginalExtension();

            Storage::disk('public')->put('storages/quiz-questions/' . $fileNameQuestion, file_get_contents($filePicture));
            $questionData['question_image'] = $fileNameQuestion;
        }
        // If no new image uploaded, keep existing image (don't modify question_image field)

        $question->update($questionData);

        // Update options for multiple choice and multiple select questions
        if (in_array($request->question_type, ['multiple_choice', 'multiple_select'])) {
            // Get existing options before deleting
            $existingOptions = $question->options->keyBy('order_index');

            $question->options()->delete(); // Remove old options

            // Debug logging
            Log::info('Edit Question Options Debug:', [
                'question_type' => $request->question_type,
                'options' => $request->options,
                'options_count' => count($request->options),
                'existing_options' => $existingOptions,
                'all_request_data' => $request->all()
            ]);

            foreach ($request->options as $index => $option) {
                // Check if option has content (text or new image or existing image)
                $hasText = !empty($option['text']);
                $hasNewImage = isset($option['image']) && $option['image'] && $option['image']->isValid();
                $hasExistingImage = isset($existingOptions[$index]) && $existingOptions[$index]->option_image;

                // Always create option if it existed before OR has any content
                if ($hasText || $hasNewImage || $hasExistingImage) {
                    // Different handling for multiple_choice vs multiple_select
                    if ($request->question_type === 'multiple_choice') {
                        // For multiple_choice, use correct_option field
                        $correctOption = $request->input('correct_option');
                        $optionData = [
                            'option_text' => $option['text'] ?? null,
                            'is_correct' => ($index == $correctOption),
                            'order_index' => $index,
                        ];
                    } else {
                        // For multiple_select, use is_correct from form data
                        $optionData = [
                            'option_text' => $option['text'] ?? null,
                            'is_correct' => (bool) ($option['is_correct'] ?? false),
                            'order_index' => $index,
                        ];
                    }

                    // Handle option image upload
                    if ($hasNewImage) {
                        // Delete old image if exists (use order_index as key)
                        if ($hasExistingImage) {
                            if (Storage::disk('public')->exists('storages/quiz-options/' . $existingOptions[$index]->option_image)) {
                                Storage::disk('public')->delete('storages/quiz-options/' . $existingOptions[$index]->option_image);
                            }
                        }

                        $filePicture = $option['image'];
                        $fileNameOption = 'quiz_options_' . rand(0, 999999999);
                        $fileNameOption .= '_' . rand(0, 9999999999) . '.' . $filePicture->getClientOriginalExtension();

                        Storage::disk('public')->put('storages/quiz-options/' . $fileNameOption, file_get_contents($filePicture));
                        $optionData['option_image'] = $fileNameOption;
                    } else {
                        // Keep existing image if no new image uploaded (use order_index as key)
                        if ($hasExistingImage) {
                            $optionData['option_image'] = $existingOptions[$index]->option_image;
                        }
                    }

                    $question->options()->create($optionData);
                }
            }
        }

        return response()->json(['message' => 'Pertanyaan berhasil diperbarui']);
    }

    public function destroy(Course $course, Quiz $quiz, QuizQuestion $question)
    {
        $this->authorize('delete-quiz-question');

        $question->delete();

        return response()->json(['message' => 'Pertanyaan berhasil dihapus']);
    }

    public function downloadTemplate(Course $course, Quiz $quiz)
    {
        $this->authorize('create-quiz-question');

        return Excel::download(new QuizQuestionImportTemplate, 'quiz_questions_import_template.xlsx');
    }

    public function import(Request $request, Course $course, Quiz $quiz)
    {
        $this->authorize('create-quiz-question');

        $request->validate([
            'import_file' => 'required|file|mimes:xlsx,xls|max:10240' // 10MB max
        ]);

        try {
            $import = new QuizQuestionImport($quiz);

            // Debug: Log the import process
            Log::info('Starting quiz question import', [
                'quiz_id' => $quiz->id,
                'file_name' => $request->file('import_file')->getClientOriginalName()
            ]);

            Excel::import($import, $request->file('import_file'));

            $successCount = $import->getSuccessCount();
            $errors = $import->getErrors();

            $message = "Berhasil mengimpor {$successCount} pertanyaan.";
            if (!empty($errors)) {
                $message .= " Terdapat " . count($errors) . " error: " . implode(', ', $errors);
            }

            return response()->json([
                'message' => $message,
                'success_count' => $successCount,
                'errors' => $errors
            ]);

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            Log::error('Quiz Question Import Validation Error', [
                'errors' => $e->errors(),
                'failures' => $e->failures()
            ]);

            $errorMessages = [];
            foreach ($e->failures() as $failure) {
                $errorMessages[] = "Row {$failure->row()}: " . implode(', ', $failure->errors());
            }

            return response()->json([
                'message' => 'Validasi data gagal: ' . implode('; ', $errorMessages)
            ], 422);

        } catch (\Exception $e) {
            Log::error('Quiz Question Import Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'message' => 'Terjadi kesalahan saat mengimpor file: ' . $e->getMessage()
            ], 500);
        }
    }

    public function debugTemplate(Course $course, Quiz $quiz)
    {
        $this->authorize('create-quiz-question');

        try {
            // Test reading the template
            $template = new QuizQuestionImportTemplate();
            $data = $template->array();

            Log::info('Template data', $data);

            return response()->json([
                'message' => 'Template data retrieved successfully',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Template debug error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Template debug error: ' . $e->getMessage()
            ], 500);
        }
    }
}
