<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiAIService
{
    private string $apiKey;

    private string $modelId;

    private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
        $this->modelId = config('services.gemini.model');

        if (! $this->apiKey) {
            throw new Exception('Gemini API key is not configured');
        }
    }

    /**
     * Parse natural language input to extract transaction details
     */
    public function parseTransaction(string $input): array
    {
        $prompt = $this->buildTransactionParsingPrompt($input);
        $response = $this->callGeminiAPI($prompt);

        return $this->extractTransactionData($response);
    }

    /**
     * Categorize a transaction based on description
     */
    public function categorizeTransaction(string $description): string
    {
        $prompt = $this->buildCategorizationPrompt($description);
        $response = $this->callGeminiAPI($prompt);

        return $this->extractCategory($response);
    }

    /**
     * Analyze spending patterns and provide insights
     */
    public function analyzeSpending(array $transactions, array $userStats): string
    {
        $prompt = $this->buildAnalysisPrompt($transactions, $userStats);
        $response = $this->callGeminiAPI($prompt);

        return $this->extractInsights($response);
    }

    /**
     * Generate budget recommendations
     */
    public function generateBudgetRecommendations(array $spendingData): string
    {
        $prompt = $this->buildBudgetPrompt($spendingData);
        $response = $this->callGeminiAPI($prompt);

        return $this->extractInsights($response);
    }

    /**
     * Generate personalized financial advice
     */
    public function generateFinancialAdvice(array $userFinancialData): string
    {
        $prompt = $this->buildAdvicePrompt($userFinancialData);
        $response = $this->callGeminiAPI($prompt);

        return $this->extractInsights($response);
    }

    /**
     * Chat with AI assistant about finances
     */
    public function chat(string $userMessage, array $context = []): string
    {
        $prompt = $this->buildChatPrompt($userMessage, $context);
        $response = $this->callGeminiAPI($prompt);

        return $this->extractInsights($response);
    }

    /**
     * Make API call to Gemini
     */
    private function callGeminiAPI(string $prompt): string
    {
        try {
            $payload = [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            [
                                'text' => $prompt,
                            ],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'thinkingConfig' => [
                        'thinkingBudget' => -1,
                    ],
                ],
            ];

            $url = "{$this->baseUrl}/{$this->modelId}:streamGenerateContent?key={$this->apiKey}";

            $response = Http::timeout(30)->post($url, $payload);

            if ($response->failed()) {
                Log::error('Gemini API Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                throw new Exception('Gemini API request failed');
            }

            $body = $response->body();
            $lines = array_filter(explode("\n", trim($body)));

            if (empty($lines)) {
                throw new Exception('Empty response from Gemini API');
            }

            $allText = '';
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) {
                    continue;
                }

                try {
                    $chunk = @json_decode($line, true);
                    if ($chunk && isset($chunk['candidates'][0]['content']['parts'])) {
                        foreach ($chunk['candidates'][0]['content']['parts'] as $part) {
                            if (isset($part['text'])) {
                                $allText .= $part['text'];
                            }
                        }
                    }
                } catch (Exception $e) {
                    continue;
                }
            }

            if (empty($allText)) {
                return 'Unable to get a response from the AI. Please try again.';
            }

            return $allText;

        } catch (Exception $e) {
            Log::error('Gemini API Exception', ['error' => $e->getMessage()]);

            return 'Error communicating with AI: '.$e->getMessage();
        }
    }

    /**
     * Build prompt for transaction parsing
     */
    private function buildTransactionParsingPrompt(string $input): string
    {
        return <<<PROMPT
Analyze the following user input and extract transaction details. Return a JSON response with this exact structure:
{
    "amount": numeric value (required),
    "type": "income" or "expense" (required),
    "category": "Food", "Transport", "Entertainment", "Utilities", "Other", etc. (optional),
    "description": string (optional),
    "date": "YYYY-MM-DD" format or "today" if not specified (optional),
    "confidence": 0-1 (how confident you are in this parsing)
}

User input: "$input"

Rules:
- If amount is not specified, set confidence to 0.5
- Always return valid JSON only, no additional text
- Use common Indonesian or English transaction descriptions

PROMPT;
    }

    /**
     * Build prompt for categorization
     */
    private function buildCategorizationPrompt(string $description): string
    {
        return <<<PROMPT
Categorize the following transaction description into ONE of these categories:
Food, Transport, Entertainment, Utilities, Shopping, Health, Education, Finance, Other

Description: "$description"

Return ONLY the category name, nothing else.
PROMPT;
    }

    /**
     * Build prompt for spending analysis
     */
    private function buildAnalysisPrompt(array $transactions, array $userStats): string
    {
        $transactionsSummary = json_encode($transactions);
        $statsSummary = json_encode($userStats);

        return <<<PROMPT
Analyze the user's spending patterns and provide 3-4 key insights.

Transactions: $transactionsSummary
User Stats: $statsSummary

Provide insights in a conversational, friendly tone focusing on:
1. Spending trends
2. Areas of high expense
3. Positive spending habits
4. One actionable recommendation

Format as bullet points or short paragraphs.
PROMPT;
    }

    /**
     * Build prompt for budget recommendations
     */
    private function buildBudgetPrompt(array $spendingData): string
    {
        $data = json_encode($spendingData);

        return <<<PROMPT
Based on the user's spending data, suggest a monthly budget allocation.

Spending Data: $data

Provide recommendations in a clear format:
- Category: Recommended Amount (Reason)

Consider the 50/30/20 rule (50% needs, 30% wants, 20% savings) as a guideline.
PROMPT;
    }

    /**
     * Build prompt for financial advice
     */
    private function buildAdvicePrompt(array $userFinancialData): string
    {
        $data = json_encode($userFinancialData);

        return <<<PROMPT
Provide 3-5 personalized financial advice tips for this user based on their financial profile.

Financial Profile: $data

Tips should be:
- Practical and actionable
- Personalized to their situation
- Encouraging and motivational
- Written in simple, clear language

Format as a numbered list.
PROMPT;
    }

    /**
     * Build prompt for chat interactions
     */
    private function buildChatPrompt(string $userMessage, array $context): string
    {
        $contextStr = json_encode($context);

        return <<<PROMPT
You are a helpful financial advisor AI. Answer the user's question about personal finance, budgeting, expense tracking, or money management.

User Financial Context: $contextStr
User Message: "$userMessage"

Provide a helpful, friendly response. Keep it concise (2-3 sentences) unless more detail is needed.
PROMPT;
    }

    /**
     * Extract transaction data from API response
     */
    private function extractTransactionData(string $response): array
    {
        try {
            preg_match('/\{.*\}/s', $response, $matches);
            if (! $matches) {
                return ['error' => 'Could not parse response'];
            }

            return json_decode($matches[0], true) ?? ['error' => 'Invalid JSON'];
        } catch (Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Extract category from response
     */
    private function extractCategory(string $response): string
    {
        return trim($response) ?: 'Other';
    }

    /**
     * Extract insights from response
     */
    private function extractInsights(string $response): string
    {
        return trim($response) ?: 'No response available';
    }

    /**
     * Extract recommendations from response
     */
    private function extractRecommendations(string $response): string
    {
        return $this->extractInsights($response);
    }

    /**
     * Extract advice from response
     */
    private function extractAdvice(string $response): string
    {
        return $this->extractInsights($response);
    }

    /**
     * Extract chat response
     */
    private function extractChatResponse(string $response): string
    {
        return $this->extractInsights($response);
    }
}
