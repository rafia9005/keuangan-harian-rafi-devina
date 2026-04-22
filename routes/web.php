<?php

use App\Http\Controllers\AIController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Transaction Routes (Protected by Auth)
Route::middleware('auth')->group(function () {
    Route::resource('transactions', TransactionController::class);

    // AI Assistant route
    Route::get('/ai-assistant', function () {
        return view('ai-assistant');
    })->name('ai-assistant');

    // AI Routes
    Route::post('/ai/parse-transaction', [AIController::class, 'parseAndCreateTransaction'])->name('ai.parse-transaction');
    Route::post('/ai/confirm-transaction', [AIController::class, 'confirmTransaction'])->name('ai.confirm-transaction');
    Route::get('/ai/spending-analysis', [AIController::class, 'getSpendingAnalysis'])->name('ai.spending-analysis');
    Route::get('/ai/budget-recommendations', [AIController::class, 'getBudgetRecommendations'])->name('ai.budget-recommendations');
    Route::get('/ai/financial-advice', [AIController::class, 'getFinancialAdvice'])->name('ai.financial-advice');
    Route::post('/ai/chat', [AIController::class, 'chat'])->name('ai.chat');
});
