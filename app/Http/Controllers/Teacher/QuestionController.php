<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Option;
use App\Services\GeminiService;
use App\Imports\QuestionsImport;
use App\Exports\QuestionsTemplateExport;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuestionController extends Controller
{
    protected $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    /**
     * Show quiz builder for a lesson.
     */
    public function index($lessonId)
    {
        $lesson = Lesson::with(['questions.options', 'course'])
            ->whereHas('course', function ($query) {
                $query->where('teacher_id', auth()->id());
            })
            ->where('type', 'quiz')
            ->findOrFail($lessonId);

        return view('teacher.quiz.builder', compact('lesson'));
    }

    /**
     * Store a new question with options.
     */
    public function store(Request $request, $lessonId)
    {
        $lesson = Lesson::whereHas('course', function ($query) {
            $query->where('teacher_id', auth()->id());
        })->where('type', 'quiz')->findOrFail($lessonId);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2|max:6',
            'options.*' => 'required|string|max:255',
            'correct_option' => 'required|integer|min:0',
        ]);

        $question = Question::create([
            'lesson_id' => $lesson->id,
            'question_text' => $validated['question_text'],
        ]);

        foreach ($validated['options'] as $index => $optionText) {
            Option::create([
                'question_id' => $question->id,
                'option_text' => $optionText,
                'is_correct' => $index == $validated['correct_option'],
            ]);
        }

        return back()->with('success', 'Soal berhasil ditambahkan!');
    }

    /**
     * Remove a question.
     */
    public function destroy($questionId)
    {
        $question = Question::whereHas('lesson.course', function ($query) {
            $query->where('teacher_id', auth()->id());
        })->findOrFail($questionId);

        $question->delete();

        return back()->with('success', 'Soal berhasil dihapus!');
    }

    /**
     * Update an existing question with options.
     */
    public function update(Request $request, $questionId)
    {
        $question = Question::whereHas('lesson.course', function ($query) {
            $query->where('teacher_id', auth()->id());
        })->findOrFail($questionId);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2|max:6',
            'options.*' => 'required|string|max:255',
            'correct_option' => 'required|integer|min:0',
        ]);

        // Update question text
        $question->update([
            'question_text' => $validated['question_text'],
        ]);

        // Delete old options
        $question->options()->delete();

        // Create new options
        foreach ($validated['options'] as $index => $optionText) {
            Option::create([
                'question_id' => $question->id,
                'option_text' => $optionText,
                'is_correct' => $index == $validated['correct_option'],
            ]);
        }

        return back()->with('success', 'Soal berhasil diperbarui!');
    }

    /**
     * Generate quiz questions using AI.
     */
    public function generateAI(Request $request, $lessonId)
    {
        $lesson = Lesson::whereHas('course', function ($query) {
            $query->where('teacher_id', auth()->id());
        })->where('type', 'quiz')->findOrFail($lessonId);

        $validated = $request->validate([
            'topic' => 'required|string|max:255',
            'count' => 'required|integer|min:1|max:10',
        ]);

        try {
            $questions = $this->geminiService->generateQuizQuestions(
                $validated['topic'],
                $validated['count']
            );

            // Store generated questions (if successful)
            foreach ($questions as $questionData) {
                $question = Question::create([
                    'lesson_id' => $lesson->id,
                    'question_text' => $questionData['question'],
                ]);

                foreach ($questionData['options'] as $index => $optionText) {
                    Option::create([
                        'question_id' => $question->id,
                        'option_text' => $optionText,
                        'is_correct' => $index == $questionData['correct'],
                    ]);
                }
            }

            return back()->with('success', 'Soal AI berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal generate soal: ' . $e->getMessage());
        }
    }

    /**
     * Download CSV template for bulk question import.
     */
    public function downloadTemplate($lessonId)
    {
        try {
            $lesson = Lesson::whereHas('course', function ($query) {
                $query->where('teacher_id', auth()->id());
            })->where('type', 'quiz')->findOrFail($lessonId);

            $filename = 'template_soal_' . Str::slug($lesson->title) . '.csv';
            $export = new QuestionsTemplateExport();
            $csv = $export->generate();

            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        } catch (\Exception $e) {
            \Log::error('Template download error: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengunduh template: ' . $e->getMessage());
        }
    }

    /**
     * Import questions from CSV file.
     */
    public function import(Request $request, $lessonId)
    {
        $lesson = Lesson::whereHas('course', function ($query) {
            $query->where('teacher_id', auth()->id());
        })->where('type', 'quiz')->findOrFail($lessonId);

        $validated = $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        try {
            $import = new QuestionsImport($lesson->id);
            $filePath = $request->file('file')->getRealPath();
            $count = $import->import($filePath);

            return back()->with('success', "Berhasil mengimport {$count} soal!");
        } catch (\Exception $e) {
            \Log::error('Question import error: ' . $e->getMessage());
            return back()->with('error', 'Gagal import soal: ' . $e->getMessage());
        }
    }
}
