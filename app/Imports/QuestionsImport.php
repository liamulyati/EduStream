<?php

namespace App\Imports;

use App\Models\Question;
use App\Models\Option;

class QuestionsImport
{
    protected $lessonId;
    protected $importedCount = 0;
    protected $errors = [];

    public function __construct($lessonId)
    {
        $this->lessonId = $lessonId;
    }

    /**
     * Process CSV file.
     */
    public function import($filePath)
    {
        $file = fopen($filePath, 'r');

        if (!$file) {
            throw new \Exception('Tidak dapat membuka file');
        }

        // Read header row
        $headers = fgetcsv($file);

        if (!$headers || !$this->validateHeaders($headers)) {
            fclose($file);
            throw new \Exception('Format file tidak valid. Pastikan menggunakan template yang benar.');
        }

        $rowNumber = 1;

        while (($row = fgetcsv($file)) !== false) {
            $rowNumber++;

            if (count($row) < 7) {
                $this->errors[] = "Baris {$rowNumber}: Data tidak lengkap";
                continue;
            }

            try {
                $this->importRow($row, $rowNumber);
            } catch (\Exception $e) {
                $this->errors[] = "Baris {$rowNumber}: " . $e->getMessage();
            }
        }

        fclose($file);

        if (!empty($this->errors)) {
            throw new \Exception(implode(' | ', $this->errors));
        }

        return $this->importedCount;
    }

    /**
     * Validate CSV headers.
     */
    protected function validateHeaders($headers)
    {
        $required = ['question_text', 'option_a', 'option_b', 'option_c', 'option_d', 'option_e', 'correct_answer'];

        foreach ($required as $index => $field) {
            if (!isset($headers[$index]) || strtolower(trim($headers[$index])) !== $field) {
                return false;
            }
        }

        return true;
    }

    /**
     * Import a single row.
     */
    protected function importRow($row, $rowNumber)
    {
        $questionText = trim($row[0]);
        $optionA = trim($row[1]);
        $optionB = trim($row[2]);
        $optionC = trim($row[3] ?? '');
        $optionD = trim($row[4] ?? '');
        $optionE = trim($row[5] ?? '');
        $correctAnswer = strtoupper(trim($row[6]));

        // Validation
        if (empty($questionText)) {
            throw new \Exception('Pertanyaan tidak boleh kosong');
        }

        if (empty($optionA) || empty($optionB)) {
            throw new \Exception('Minimal opsi A dan B harus diisi');
        }

        if (!in_array($correctAnswer, ['A', 'B', 'C', 'D', 'E'])) {
            throw new \Exception('Jawaban benar harus A, B, C, D, atau E');
        }

        // Create question
        $question = Question::create([
            'lesson_id' => $this->lessonId,
            'question_text' => $questionText,
        ]);

        // Create options
        $options = [
            'A' => $optionA,
            'B' => $optionB,
            'C' => $optionC,
            'D' => $optionD,
            'E' => $optionE,
        ];

        foreach ($options as $letter => $text) {
            if (!empty($text)) {
                Option::create([
                    'question_id' => $question->id,
                    'option_text' => $text,
                    'is_correct' => $letter === $correctAnswer,
                ]);
            }
        }

        $this->importedCount++;
    }

    /**
     * Get the number of imported questions.
     */
    public function getImportedCount(): int
    {
        return $this->importedCount;
    }
}
