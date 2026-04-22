@extends('layouts.head')

@section('content')
<div class="min-h-[calc(100vh-120px)] flex items-center justify-center">
    <div class="w-full max-w-sm">
        <div class="card p-8">
            <h2 class="text-2xl font-bold mb-2">Masuk</h2>
            <p class="text-sm text-muted mb-6">Kelola keuangan Anda dengan mudah</p>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium mb-2">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="input-field w-full px-3 py-2"
                        placeholder="nama@email.com"
                        required>
                    @error('email')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-2">Password</label>
                    <input type="password" id="password" name="password"
                        class="input-field w-full px-3 py-2"
                        placeholder="••••••••"
                        required>
                    @error('password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-primary w-full py-2 mt-6">
                    Masuk
                </button>
            </form>

            <div class="my-4 divider"></div>

            <p class="text-sm text-muted text-center">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="link font-medium">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
