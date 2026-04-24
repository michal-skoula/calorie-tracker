<?php

namespace App\Services;

use OpenAI\Client;
use RuntimeException;

class MealAnalysisService
{
    public function __construct(private readonly Client $client) {}

    /**
     * Analyze a meal image and return nutrition data.
     *
     * @return array{calories: int, protein: int, carbs: int, fat: int, confidence: string, notes: string}
     */
    public function analyze(string $base64Image, ?string $description, string $mimeType = 'image/jpeg'): array
    {
        $model = config('services.openrouter.model', 'google/gemini-flash-1.5');

        $prompt = $this->buildPrompt($description);

        $response = $this->client->chat()->create([
            'model' => $model,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'image_url',
                            'image_url' => [
                                'url' => "data:{$mimeType};base64,{$base64Image}",
                            ],
                        ],
                        [
                            'type' => 'text',
                            'text' => $prompt,
                        ],
                    ],
                ],
            ],
        ]);

        $rawContent = $response->choices[0]->message->content ?? '';

        return [
            'model_used' => $model,
            'prompt' => $prompt,
            'raw_response' => $rawContent,
            'nutrition' => $this->parseNutrition($rawContent),
        ];
    }

    private function buildPrompt(?string $description): string
    {
        $hint = $description ? "\nDescription hint: {$description}" : '';

        return <<<PROMPT
You are a nutrition expert. Analyze this meal image and return ONLY valid JSON with exactly these fields:
{"calories": integer, "protein": integer, "carbs": integer, "fat": integer, "confidence": "high|medium|low", "notes": "brief description"}
All numeric values must be integers (grams for macros, kcal for calories).{$hint}
PROMPT;
    }

    /**
     * @return array{calories: int, protein: int, carbs: int, fat: int, confidence: string, notes: string}
     */
    private function parseNutrition(string $rawContent): array
    {
        $cleaned = preg_replace('/```(?:json)?\s*|\s*```/', '', $rawContent);
        $cleaned = trim((string) $cleaned);

        $data = json_decode($cleaned, true);

        if (! is_array($data) || ! isset($data['calories'])) {
            throw new RuntimeException("Failed to parse AI nutrition response: {$rawContent}");
        }

        return [
            'calories' => (int) ($data['calories'] ?? 0),
            'protein' => (int) ($data['protein'] ?? 0),
            'carbs' => (int) ($data['carbs'] ?? 0),
            'fat' => (int) ($data['fat'] ?? 0),
            'confidence' => (string) ($data['confidence'] ?? 'low'),
            'notes' => (string) ($data['notes'] ?? ''),
        ];
    }
}
