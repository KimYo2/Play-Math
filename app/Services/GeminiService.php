<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected ?string $apiKey = null;
    protected string $model = 'gemini-2.5-flash'; // Free tier model
    protected string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
        $this->model = config('services.gemini.model', 'gemini-2.5-flash');
    }

    /**
     * Validate API key before use
     */
    protected function validateApiKey(): void
    {
        if (empty($this->apiKey)) {
            throw new \Exception('Gemini API key is not configured. Please set GEMINI_API_KEY in your .env file.');
        }
    }

    /**
     * Generate content using Gemini API (Google AI Studio Free Tier)
     */
    public function generateContent(string $prompt, array $options = []): ?string
    {
        $this->validateApiKey();

        try {
            $url = "{$this->baseUrl}/{$this->model}:generateContent?key={$this->apiKey}";

            $response = Http::timeout(60)
                ->post($url, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => $options['temperature'] ?? 0.7,
                        'topK' => $options['topK'] ?? 40,
                        'topP' => $options['topP'] ?? 0.95,
                        'maxOutputTokens' => $options['maxOutputTokens'] ?? 8192,
                    ],
                ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    return $data['candidates'][0]['content']['parts'][0]['text'];
                }

                // Check for error in response
                if (isset($data['error'])) {
                    $errorMsg = $data['error']['message'] ?? 'Unknown API error';
                    Log::error('Gemini API Error in Response', [
                        'error' => $data['error'],
                    ]);
                    throw new \Exception("Gemini API Error: {$errorMsg}");
                }
            }

            // Log detailed error
            $status = $response->status();
            $body = $response->body();

            Log::error('Gemini API Error', [
                'status' => $status,
                'response' => $body,
                'url' => $url,
                'model' => $this->model,
            ]);

            // Try to extract error message from response
            $errorData = $response->json();
            if (isset($errorData['error']['message'])) {
                $errorMsg = $errorData['error']['message'];
                throw new \Exception("Gemini API Error ({$status}): {$errorMsg}");
            }

            // Show first 200 chars of response for debugging
            $bodyPreview = strlen($body) > 200 ? substr($body, 0, 200) . '...' : $body;
            throw new \Exception("Gemini API Error: HTTP {$status}. Response: {$bodyPreview}");
        } catch (\Exception $e) {
            Log::error('Gemini API Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }

    /**
     * Generate lesson content
     */
    public function generateLesson(string $topic, string $level = 'dasar'): ?array
    {
        $prompt = "Buatkan konten pelajaran matematika dengan topik: {$topic} untuk level {$level}.

Format output harus dalam JSON dengan struktur berikut:
{
    \"title\": \"Judul pelajaran\",
    \"description\": \"Deskripsi singkat pelajaran\",
    \"content\": \"Konten lengkap pelajaran dalam format HTML atau markdown. Harus mencakup penjelasan konsep, contoh soal, dan latihan.\"
}

Pastikan:
- Konten dalam Bahasa Indonesia
- Sesuai dengan kurikulum matematika SMP/SMA
- Mudah dipahami dengan contoh yang jelas
- Minimal 500 kata untuk konten";

        $response = $this->generateContent($prompt, ['maxOutputTokens' => 8192]);

        if ($response) {
            // Extract JSON from response (might have markdown code blocks)
            $json = $this->extractJson($response);

            if ($json) {
                return json_decode($json, true);
            }
        }

        return null;
    }

    /**
     * Generate quiz with questions
     */
    public function generateQuiz(string $topic, int $questionCount = 10): ?array
    {
        $prompt = "Buatkan quiz matematika dengan topik: {$topic} sebanyak {$questionCount} soal.

Format output harus dalam JSON dengan struktur berikut:
{
    \"title\": \"Judul quiz\",
    \"description\": \"Deskripsi quiz\",
    \"questions\": [
        {
            \"question_text\": \"Pertanyaan\",
            \"option_a\": \"Pilihan A\",
            \"option_b\": \"Pilihan B\",
            \"option_c\": \"Pilihan C\",
            \"option_d\": \"Pilihan D\",
            \"correct_option\": \"A\",
            \"score\": 10
        }
    ]
}

Pastikan:
- Semua pertanyaan dalam Bahasa Indonesia
- Setiap soal memiliki 4 pilihan (A, B, C, D)
- Hanya ada 1 jawaban benar per soal
- Tingkat kesulitan sesuai dengan topik
- Jawaban benar ditandai dengan huruf (A, B, C, atau D)
- Setiap soal bernilai 10 poin";

        $response = $this->generateContent($prompt, ['maxOutputTokens' => 8192]);

        if ($response) {
            $json = $this->extractJson($response);

            if ($json) {
                return json_decode($json, true);
            }
        }

        return null;
    }

    /**
     * Extract JSON from response (handles markdown code blocks)
     */
    protected function extractJson(string $text): ?string
    {
        // Try to find JSON in markdown code blocks
        if (preg_match('/```(?:json)?\s*(\{.*?\})\s*```/s', $text, $matches)) {
            return $matches[1];
        }

        // Try to find JSON object directly
        if (preg_match('/(\{.*\})/s', $text, $matches)) {
            return $matches[1];
        }

        return null;
    }
}

