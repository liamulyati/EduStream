<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
        // Use available model (gemini-2.5-flash)
        $this->apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';
    }

    /**
     * Ask a question to Gemini AI.
     */
    public function askQuestion(string $prompt): string
    {
        if (empty($this->apiKey)) {
            return "⚠️ Fitur AI belum dikonfigurasi. Silakan hubungi administrator untuk menambahkan GEMINI_API_KEY di file .env";
        }

        try {
            $response = Http::timeout(30)->post($this->apiUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $answer = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

                if (!empty($answer)) {
                    return $answer;
                }

                \Log::warning('Gemini returned empty answer', ['data' => $data]);
                return 'Maaf, AI tidak memberikan respons. Silakan coba lagi.';
            }

            // Check for rate limit error
            $statusCode = $response->status();
            $body = $response->json();

            if ($statusCode == 429 || (isset($body['error']['status']) && $body['error']['status'] == 'RESOURCE_EXHAUSTED')) {
                \Log::warning('Gemini API rate limit exceeded', ['response' => $body]);
                return '⏳ API sedang sibuk. Silakan tunggu beberapa saat dan coba lagi.';
            }

            \Log::error('Gemini API Error', [
                'status' => $statusCode,
                'body' => $body
            ]);
            return 'Gagal mendapatkan respons dari AI. Silakan coba lagi dalam beberapa saat.';

        } catch (\Exception $e) {
            \Log::error('Gemini API Exception: ' . $e->getMessage());
            return 'Terjadi kesalahan saat menghubungi AI. Silakan coba lagi.';
        }
    }

    /**
     * Generate quiz questions using AI.
     */
    public function generateQuizQuestions(string $topic, int $count): array
    {
        if (empty($this->apiKey)) {
            throw new \Exception('API Key Gemini belum dikonfigurasi. Silakan tambahkan GEMINI_API_KEY di file .env');
        }

        $prompt = "Buatkan {$count} soal pilihan ganda tentang topik '{$topic}' dalam format JSON. 
        Setiap soal harus memiliki:
        - question: teks pertanyaan
        - options: array 4 pilihan jawaban
        - correct: index jawaban yang benar (0-3)
        
        Kembalikan dalam format JSON array seperti ini:
        [
            {
                \"question\": \"Pertanyaan 1?\",
                \"options\": [\"A\", \"B\", \"C\", \"D\"],
                \"correct\": 0
            }
        ]
        
        PENTING: Hanya kembalikan JSON array, tanpa teks tambahan apapun.";

        try {
            $response = Http::timeout(60)->post($this->apiUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if (!$response->successful()) {
                \Log::error('Gemini API Error Response', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                throw new \Exception('API Gemini mengembalikan error: ' . $response->status());
            }

            $data = $response->json();
            $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

            if (empty($text)) {
                \Log::error('Gemini returned empty response', ['data' => $data]);
                throw new \Exception('Respons dari AI kosong');
            }

            // Log the raw response for debugging
            \Log::info('Gemini raw response', ['text' => $text]);

            // Extract JSON from response - handle multiple formats
            $text = trim($text);

            // Remove markdown code blocks (```json ... ``` or ``` ... ```)
            $text = preg_replace('/^```(?:json)?\s*\n?/m', '', $text);
            $text = preg_replace('/\n?```\s*$/m', '', $text);
            $text = trim($text);

            // Try to decode JSON
            $questions = json_decode($text, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                \Log::error('JSON decode error', [
                    'error' => json_last_error_msg(),
                    'text' => $text
                ]);
                throw new \Exception('Format respons AI tidak valid: ' . json_last_error_msg());
            }

            if (!is_array($questions)) {
                \Log::error('Response is not an array', ['questions' => $questions]);
                throw new \Exception('Format respons AI tidak valid: bukan array');
            }

            // Validate question structure
            foreach ($questions as $index => $question) {
                if (!isset($question['question']) || !isset($question['options']) || !isset($question['correct'])) {
                    \Log::error('Invalid question structure', ['index' => $index, 'question' => $question]);
                    throw new \Exception("Soal ke-" . ($index + 1) . " tidak memiliki struktur yang benar");
                }

                if (!is_array($question['options']) || count($question['options']) < 2) {
                    throw new \Exception("Soal ke-" . ($index + 1) . " harus memiliki minimal 2 opsi jawaban");
                }

                if (!is_numeric($question['correct']) || $question['correct'] < 0 || $question['correct'] >= count($question['options'])) {
                    throw new \Exception("Soal ke-" . ($index + 1) . " memiliki index jawaban yang tidak valid");
                }
            }

            \Log::info('Successfully generated questions', ['count' => count($questions)]);
            return $questions;

        } catch (\Exception $e) {
            \Log::error('Gemini Quiz Generation Error: ' . $e->getMessage(), [
                'topic' => $topic,
                'count' => $count
            ]);
            throw $e;
        }
    }
}
