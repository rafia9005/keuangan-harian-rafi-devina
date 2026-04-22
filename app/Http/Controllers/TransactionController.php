<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = auth()->user()->transactions()->latest()->paginate(10);
        $income = auth()->user()->transactions()->where('type', 'income')->sum('amount');
        $expense = auth()->user()->transactions()->where('type', 'expense')->sum('amount');
        $balance = $income - $expense;

        return view('transactions.index', compact('transactions', 'income', 'expense', 'balance'));
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'information' => 'required|string|max:255',
            'amount' => 'required|integer|min:1',
            'type' => 'required|in:income,expense',
        ]);

        auth()->user()->transactions()->create($validated);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function edit(Transaction $transaction)
    {
        $this->authorize('update', $transaction);

        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $this->authorize('update', $transaction);

        $validated = $request->validate([
            'information' => 'required|string|max:255',
            'amount' => 'required|integer|min:1',
            'type' => 'required|in:income,expense',
        ]);

        $transaction->update($validated);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy(Transaction $transaction)
    {
        $this->authorize('delete', $transaction);
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus');
    }
}
