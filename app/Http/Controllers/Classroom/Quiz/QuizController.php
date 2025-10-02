<?php

namespace App\Http\Controllers\Classroom\Quiz;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use App\Http\Requests\QuizRequest;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class QuizController extends Controller
{
    public function index(Course $course)
    {
        $this->authorize('read-quiz');

        $data = [
            'title' => 'Quiz Management',
            'mods' => 'quiz',
            'course' => $course,
        ];

        return view($this->defaultLayout('classroom.quiz.index'), $data);
    }

    public function getData(Course $course)
    {
        $this->authorize('read-quiz');

        $quizzes = $course->quizzes()->with(['questions', 'attempts'])->get();

        return DataTables::of($quizzes)
            ->addColumn('questions_count', function ($quiz) {
                return $quiz->questions->count();
            })
            ->addColumn('attempts_count', function ($quiz) {
                return $quiz->attempts->count();
            })
            ->addColumn('hashid', function ($quiz) {
                return $quiz->hashid;
            })
            ->make();
    }

    public function create(Course $course)
    {
        $this->authorize('create-quiz');

        $data = [
            'title' => 'Tambah Quiz',
            'course' => $course,
        ];

        return view($this->defaultLayout('classroom.quiz.create'), $data);
    }

    public function store(QuizRequest $request, Course $course)
    {
        $this->authorize('create-quiz');

        $quiz = $course->quizzes()->create($request->validated());

        return response()->json([
            'message' => 'Data telah ditambahkan'
        ]);
    }

    public function show(Course $course, Quiz $quiz)
    {
        $this->authorize('read-quiz');

        $quiz->load(['questions.options', 'attempts.student']);

        $data = [
            'title' => 'Detail Quiz',
            'course' => $course,
            'mods' => 'quiz_question',
            'quiz' => $quiz,
        ];

        return view($this->defaultLayout('classroom.quiz.show'), $data);
    }

    public function edit(Course $course, Quiz $quiz)
    {
        $this->authorize('update-quiz');

        $data = [
            'title' => 'Edit Quiz',
            'course' => $course,
            'quiz' => $quiz,
        ];

        return view($this->defaultLayout('classroom.quiz.edit'), $data);
    }

    public function update(QuizRequest $request, Course $course, Quiz $quiz)
    {
        $this->authorize('update-quiz');

        $quiz->update($request->validated());

        return response()->json([
            'message' => 'Data telah diperbarui'
        ]);
    }

    public function destroy(Course $course, Quiz $quiz)
    {
        $this->authorize('delete-quiz');

        $quiz->delete();

        return response()->json([
            'message' => 'Data telah dihapus'
        ]);
    }
}
