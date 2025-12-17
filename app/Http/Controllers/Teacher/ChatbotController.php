<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    /**
     * Handle chatbot conversation.
     */
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'history' => 'nullable|array',
        ]);

        $userMessage = $request->input('message');
        $conversationHistory = $request->input('history', []);

        // Get Gemini API key from environment
        $apiKey = env('GEMINI_API_KEY');

        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'Gemini API key not configured. Please add GEMINI_API_KEY to your .env file.',
            ], 500);
        }

        try {
            // Build conversation context
            $context = "You are an AI assistant for EduStream, an educational platform for teachers and students. ";
            $context .= "You help teachers with course management, lesson planning, student engagement tips, and general educational queries. ";
            $context .= "Be helpful, professional, and concise. Focus on practical educational advice.\n\n";

            // Add conversation history
            if (!empty($conversationHistory)) {
                foreach ($conversationHistory as $msg) {
                    if (isset($msg['role']) && isset($msg['content'])) {
                        $context .= ucfirst($msg['role']) . ": " . $msg['content'] . "\n";
                    }
                }
            }

            // Add current user message
            $context .= "User: " . $userMessage . "\nAssistant: ";

            // List of models to try in order (Updated for Late 2025)
            $models = ['gemini-2.5-flash', 'gemini-2.5-pro', 'gemini-2.0-flash'];
            $aiResponse = null;
            $lastErrorBody = null;

            foreach ($models as $model) {
                try {
                    // Call Gemini API
                    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

                    Log::info("Attempting to call Gemini API with model: {$model}", ['url' => str_replace($apiKey, 'HIDDEN', $url)]);

                    $response = Http::withoutVerifying() // Disable SSL verification for local development
                        ->timeout(30)
                        ->withHeaders([
                            'Content-Type' => 'application/json',
                        ])
                        ->post($url, [
                            'contents' => [
                                [
                                    'parts' => [
                                        ['text' => $context]
                                    ]
                                ]
                            ],
                            'generationConfig' => [
                                'temperature' => 0.7,
                                'maxOutputTokens' => 500,
                            ]
                        ]);

                    if ($response->successful()) {
                        $data = $response->json();

                        // Extract the AI response
                        if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                            $aiResponse = $data['candidates'][0]['content']['parts'][0]['text'];
                            Log::info("Successfully received response from model: {$model}");
                            break; // Success, exit loop
                        } else {
                            Log::warning("Unexpected Gemini response structure for model {$model}", ['data' => $data]);
                        }
                    } else {
                        $lastErrorBody = $response->body();
                        Log::warning("Gemini API Error for model {$model}", [
                            'status' => $response->status(),
                            'body' => $lastErrorBody,
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::warning("Exception calling model {$model}: " . $e->getMessage());
                }
            }

            if ($aiResponse) {
                return response()->json([
                    'success' => true,
                    'message' => $aiResponse,
                ]);
            } else {
                Log::error('All Gemini models failed. Last error:', ['body' => $lastErrorBody]);
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to get response from AI. Please check API key and quotas.',
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Chatbot Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your request. Please try again.',
            ], 500);
        }
    }
}
