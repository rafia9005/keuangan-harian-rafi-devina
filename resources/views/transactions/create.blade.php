@extends('layouts.head')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-8">
        <h2 class="text-2xl font-bold mb-2">Tambah Transaksi</h2>
        <p class="text-sm text-muted mb-6">Catat pengeluaran atau pemasukan baru Anda</p>

        <form method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="information" class="block text-sm font-medium mb-2">Keterangan</label>
                <input type="text" id="information" name="information" value="{{ old('information') }}"
                    class="input-field w-full px-3 py-2"
                    placeholder="Misal: Gaji, Makan, Transportasi"
                    required>
                @error('information')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="amount" class="block text-sm font-medium mb-2">Jumlah</label>
                <input type="number" id="amount" name="amount" value="{{ old('amount') }}"
                    class="input-field w-full px-3 py-2"
                    placeholder="Masukkan jumlah"
                    required>
                @error('amount')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="type" class="block text-sm font-medium mb-2">Tipe Transaksi</label>
                <select id="type" name="type"
                    class="input-field w-full px-3 py-2"
                    required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="income" {{ old('type') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
                @error('type')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="btn-primary px-4 py-2 flex-1">
                    Simpan
                </button>
                <a href="{{ route('transactions.index') }}" class="btn-outline px-4 py-2 flex-1 text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
