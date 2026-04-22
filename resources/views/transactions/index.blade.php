@extends('layouts.head')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold">Dashboard</h1>
            <p class="text-sm text-muted mt-1">Pantau pengeluaran dan pemasukan Anda</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('ai-assistant') }}" class="btn-outline px-4 py-2">
                🤖 AI Assistant
            </a>
            <a href="{{ route('transactions.create') }}" class="btn-primary px-4 py-2">
                + Tambah Transaksi
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Income -->
        <div class="stat-card">
            <div class="label">Pemasukan</div>
            <div class="value text-green-600">Rp {{ number_format($income, 0, ',', '.') }}</div>
        </div>

        <!-- Expense -->
        <div class="stat-card">
            <div class="label">Pengeluaran</div>
            <div class="value text-red-600">Rp {{ number_format($expense, 0, ',', '.') }}</div>
        </div>

        <!-- Balance -->
        <div class="stat-card">
            <div class="label">Saldo</div>
            <div class="value {{ $balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                Rp {{ number_format($balance, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card overflow-hidden">
        <div class="border-b border-e5e7eb px-6 py-4">
            <h2 class="font-semibold">Riwayat Transaksi</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Keterangan</th>
                        <th>Jumlah</th>
                        <th>Tipe</th>
                        <th>Tanggal</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td class="font-medium">{{ $transaction->information }}</td>
                            <td>
                                <span class="font-semibold {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $transaction->type === 'income' ? '+' : '-' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $transaction->type === 'income' ? 'income' : 'expense' }}">
                                    {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                </span>
                            </td>
                            <td class="text-sm text-muted">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                            <td class="text-right space-x-2">
                                <a href="{{ route('transactions.edit', $transaction) }}" class="btn-outline text-sm px-3 py-1 inline-block">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 text-sm hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-muted">
                                <p class="mb-4">Belum ada transaksi</p>
                                <a href="{{ route('transactions.create') }}" class="btn-primary px-4 py-2">
                                    Tambah Transaksi Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="flex justify-center">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
