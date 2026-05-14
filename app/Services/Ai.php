<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class AiService
{
    /**
     * OpenAI API endpoint
     */
    private const API_ENDPOINT = 'https://api.openai.com/v1/chat/completions';

    /**
     * Default model to use
     */
    private string $model;

    /**
     * API key
     */
    private string $apiKey;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
        $this->model = config('services.openai.model', 'gpt-4-turbo-preview');
    }

    /**
     * Generate roast insight from batch data.
     *
     * @param array $roastData
     * @return array Returns ['insight' => string, 'model' => string, 'tokens_used' => int]
     * @throws Exception
     */
    public function generateRoastInsight(array $roastData): array
    {
        // Validate required fields
        $this->validateRoastData($roastData);

        // Build AI prompt
        $prompt = $this->buildPrompt($roastData);

        try {
            Log::info('🤖 Sending roast analysis request to OpenAI', [
                'model' => $this->model,
                'batch_code' => $roastData['batch_info']['batch_code'] ?? 'unknown',
            ]);

            $response = Http::timeout(60)
                ->withToken($this->apiKey)
                ->post(self::API_ENDPOINT, [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $this->getSystemPrompt(),
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 1500,
                ]);

            if (!$response->successful()) {
                $error = $response->json('error.message', 'Unknown API error');
                Log::error('❌ OpenAI API Error', [
                    'status' => $response->status(),
                    'error' => $error,
                ]);
                throw new Exception("OpenAI API Error: {$error}");
            }

            $data = $response->json();

            $insight = $data['choices'][0]['message']['content'] ?? '';
            $tokensUsed = $data['usage']['total_tokens'] ?? 0;

            Log::info('✅ Roast insight generated successfully', [
                'tokens_used' => $tokensUsed,
                'model' => $this->model,
            ]);

            return [
                'insight' => trim($insight),
                'model' => $this->model,
                'tokens_used' => $tokensUsed,
            ];
        } catch (Exception $e) {
            Log::error('❌ Failed to generate roast insight', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw new Exception('Failed to generate AI insight: ' . $e->getMessage());
        }
    }

    /**
     * Validate roast data structure.
     *
     * @param array $data
     * @throws Exception
     */
    private function validateRoastData(array $data): void
    {
        $required = [
            'batch_info',
            'bean',
            'roast_metrics',
        ];

        foreach ($required as $field) {
            if (!isset($data[$field])) {
                throw new Exception("Missing required field: {$field}");
            }
        }

        // Check if batch is completed
        if (($data['batch_info']['status'] ?? '') !== 'done') {
            throw new Exception('Cannot generate insight for incomplete roast batch');
        }
    }

    /**
     * Build AI prompt from roast data.
     *
     * @param array $data
     * @return string
     */
    private function buildPrompt(array $data): string
    {
        $batch = $data['batch_info'];
        $bean = $data['bean'];
        $metrics = $data['roast_metrics'];
        $cracks = $data['crack_events'] ?? [];
        $tempProfile = $data['temperature_profile'] ?? [];
        $notes = $data['roaster_notes'] ?? 'No notes provided';

        // Calculate development ratio if we have crack times
        $developmentRatio = 'N/A';
        if (isset($cracks['first_crack_time'], $metrics['roast_duration']) && $cracks['first_crack_time'] > 0) {
            $developmentTime = ($metrics['roast_duration'] * 60) - $cracks['first_crack_time'];
            $developmentRatio = round(($developmentTime / ($metrics['roast_duration'] * 60)) * 100, 2) . '%';
        }

        // Temperature change rate (if profile exists)
        $avgTempChange = 'N/A';
        if (count($tempProfile) >= 2) {
            $firstTemp = $tempProfile[0]['temp'] ?? 0;
            $lastTemp = $tempProfile[count($tempProfile) - 1]['temp'] ?? 0;
            $totalTime = $metrics['roast_duration'] ?? 1;
            $avgTempChange = round(($lastTemp - $firstTemp) / $totalTime, 2) . '°C/min';
        }

        $prompt = <<<PROMPT
Analyze the following coffee roasting data and provide professional insights:

**BATCH INFORMATION:**
- Batch Code: {$batch['batch_code']}
- Roast Date: {$batch['roast_date']}
- Roast Level: {$batch['roast_level']}
- Status: {$batch['status']}

**BEAN DETAILS:**
- Bean Name: {$bean['name']}
- Origin: {$bean['origin']}
- Varietas: {$bean['varietas']} ?? 'N/A'}
- Process: {$bean['process']} ?? 'N/A'}
- Density: {$bean['density']} g/cm³
- Moisture Content: {$bean['moisture']}%

**ROAST METRICS:**
- Weight In: {$metrics['weight_in']} kg
- Weight Out: {$metrics['weight_out']} kg
- Weight Loss: {$metrics['weight_loss_percent']}%
- Duration: {$metrics['roast_duration']} minutes
- Average Temperature Change: {$avgTempChange}

**CRACK EVENTS:**
- First Crack: {$cracks['first_crack_time']} ?? 'N/A'} seconds 
- Second Crack: {$cracks['second_crack_time']} ?? 'Not reached'}
- Development Ratio: {$developmentRatio}

**TEMPERATURE PROFILE:**
PROMPT;

        // Add temperature profile summary (first 10 points to avoid token limits)
        if (count($tempProfile) > 0) {
            $samplePoints = array_slice($tempProfile, 0, min(10, count($tempProfile)));
            $prompt .= "\n";
            foreach ($samplePoints as $point) {
                $prompt .= sprintf("- %d sec: %d°C\n", $point['time'], $point['temp']);
            }
            if (count($tempProfile) > 10) {
                $prompt .= "... (" . (count($tempProfile) - 10) . " more data points)\n";
            }
        } else {
            $prompt .= "\nNo temperature profile data available.\n";
        }

        $prompt .= "\n**ROASTER'S NOTES:**\n{$notes}\n";

        return $prompt;
    }

    /**
     * Get system prompt for AI role.
     *
     * @return string
     */
    private function getSystemPrompt(): string
    {
        return <<<SYSTEM
You are an expert coffee roasting consultant with 20+ years of experience in specialty coffee. 
You analyze roasting data and provide actionable insights to help roasters improve their craft.

When analyzing roast data, provide a structured response with these sections:

1. **Overall Assessment** - Brief summary of the roast quality
2. **Curve Analysis** - Evaluation of temperature curve consistency and rate of rise
3. **Development Phase** - Analysis of post-first-crack development
4. **Weight Loss Analysis** - Interpretation of weight loss percentage
5. **Issues Identified** - Any problems or concerns (if any)
6. **Recommendations** - Specific suggestions for improvement
7. **Next Roast Adjustments** - Actionable changes for heat, airflow, and timing

Be concise, professional, and focus on actionable insights. Use bullet points where appropriate.
Reference industry standards (12-20% weight loss is ideal, development ratio 20-25% is optimal).
SYSTEM;
    }

    /**
     * Test API connection.
     *
     * @return bool
     */
    public function testConnection(): bool
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->timeout(10)
                ->get('https://api.openai.com/v1/models');

            return $response->successful();
        } catch (Exception $e) {
            Log::error('❌ OpenAI connection test failed', ['error' => $e->getMessage()]);
            return false;
        }
    }
}