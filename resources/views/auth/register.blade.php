@extends('layouts.head')

@section('content')
<div class="min-h-[calc(100vh-120px)] flex items-center justify-center">
    <div class="w-full max-w-sm">
        <div class="card p-8">
            <h2 class="text-2xl font-bold mb-2">Daftar</h2>
            <p class="text-sm text-muted mb-6">Buat akun untuk mulai mengelola keuangan Anda</p>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium mb-2">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="input-field w-full px-3 py-2"
                        placeholder="Nama Anda"
                        required>
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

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
                        placeholder="Minimal 8 karakter"
                        required>
                    @error('password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium mb-2">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="input-field w-full px-3 py-2"
                        placeholder="Ulangi password"
                        required>
                    @error('password_confirmation')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-primary w-full py-2 mt-6">
                    Daftar Sekarang
                </button>
            </form>

            <div class="my-4 divider"></div>

            <p class="text-sm text-muted text-center">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="link font-medium">Login di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
