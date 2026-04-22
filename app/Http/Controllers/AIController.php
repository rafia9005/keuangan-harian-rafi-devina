<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\GeminiAIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AIController extends Controller
{
    private GeminiAIService $aiService;

    public function __construct(GeminiAIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Parse natural language and create transaction
     */
    public function parseAndCreateTransaction(Request $request): JsonResponse
    {
        $request->validate([
            'input' => 'required|string|max:500',
        ]);

        try {
            $parsed = $this->aiService->parseTransaction($request->input);

            if (isset($parsed['error'])) {
                return response()->json(['error' => $parsed['error']], 400);
            }

            // Auto-categorize if not provided
            if (empty($parsed['category'])) {
                $description = $parsed['description'] ?? $request->input;
                $parsed['category'] = $this->aiService->categorizeTransaction($description);
            }

            // Return parsed data for user confirmation
            return response()->json([
                'success' => true,
                'parsed_data' => $parsed,
                'message' => 'Transaction parsed. Please review and confirm.',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Confirm and save parsed transaction
     */
    public function confirmTransaction(Request $request): JsonResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:income,expense',
            'category' => 'required|string',
            'description' => 'nullable|string',
            'date' => 'required|date',
        ]);

        try {
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'amount' => $request->amount,
                'type' => $request->type,
                'category' => $request->category,
                'description' => $request->description,
                'date' => $request->date,
            ]);

            return response()->json([
                'success' => true,
                'transaction' => $transaction,
                'message' => 'Transaction created successfully!',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get spending analysis and insights
     */
    public function getSpendingAnalysis(): JsonResponse
    {
        try {
            $user = auth()->user();
            $transactions = $user->transactions()->get();

            // Calculate stats
            $stats = [
                'total_income' => $transactions->where('type', 'income')->sum('amount'),
                'total_expense' => $transactions->where('type', 'expense')->sum('amount'),
                'transaction_count' => $transactions->count(),
                'average_transaction' => $transactions->avg('amount'),
                'highest_expense_category' => $transactions->where('type', 'expense')
                    ->groupBy('category')
                    ->map->sum('amount')
                    ->sortDesc()
                    ->keys()
                    ->first(),
            ];

            $transactionData = $transactions->map(function ($t) {
                return [
                    'amount' => $t->amount,
                    'type' => $t->type,
                    'category' => $t->category,
                    'date' => $t->date,
                ];
            })->toArray();

            $insights = $this->aiService->analyzeSpending($transactionData, $stats);

            return response()->json([
                'success' => true,
                'stats' => $stats,
                'insights' => $insights,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get budget recommendations
     */
    public function getBudgetRecommendations(): JsonResponse
    {
        try {
            $user = auth()->user();
            $transactions = $user->transactions()
                ->where('type', 'expense')
                ->get();

            $spendingData = $transactions->groupBy('category')
                ->map->sum('amount')
                ->toArray();

            $recommendations = $this->aiService->generateBudgetRecommendations($spendingData);

            return response()->json([
                'success' => true,
                'recommendations' => $recommendations,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get personalized financial advice
     */
    public function getFinancialAdvice(): JsonResponse
    {
        try {
            $user = auth()->user();
            $transactions = $user->transactions()->get();

            $financialData = [
                'total_income' => $transactions->where('type', 'income')->sum('amount'),
                'total_expense' => $transactions->where('type', 'expense')->sum('amount'),
                'balance' => $transactions->where('type', 'income')->sum('amount') -
                             $transactions->where('type', 'expense')->sum('amount'),
                'transaction_count' => $transactions->count(),
                'top_expenses' => $transactions->where('type', 'expense')
                    ->groupBy('category')
                    ->map->sum('amount')
                    ->sortDesc()
                    ->toArray(),
            ];

            $advice = $this->aiService->generateFinancialAdvice($financialData);

            return response()->json([
                'success' => true,
                'advice' => $advice,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Chat with AI assistant
     */
    public function chat(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        try {
            $user = auth()->user();
            $transactions = $user->transactions()->get();

            $context = [
                'total_income' => $transactions->where('type', 'income')->sum('amount'),
                'total_expense' => $transactions->where('type', 'expense')->sum('amount'),
                'transaction_count' => $transactions->count(),
            ];

            $response = $this->aiService->chat($request->message, $context);

            return response()->json([
                'success' => true,
                'response' => $response,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
