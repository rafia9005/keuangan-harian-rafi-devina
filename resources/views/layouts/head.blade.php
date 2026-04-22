<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Keuangan Harian' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #ffffff;
            color: #000000;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
        }

        .btn-primary {
            background: #000000;
            color: #ffffff;
            border: 1px solid #000000;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #1a1a1a;
            border-color: #1a1a1a;
        }

        .btn-outline {
            background: transparent;
            color: #000000;
            border: 1px solid #e5e7eb;
            transition: all 0.2s ease;
        }

        .btn-outline:hover {
            background: #f5f5f5;
            border-color: #000000;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .card:hover {
            border-color: #000000;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .input-field {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            color: #000000;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: #000000;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
        }

        .input-field::placeholder {
            color: #9ca3af;
        }

        .badge {
            background: #f3f4f6;
            color: #1f2937;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            padding: 2px 8px;
        }

        .badge.income {
            background: #f0fdf4;
            color: #166534;
        }

        .badge.expense {
            background: #fef2f2;
            color: #991b1b;
        }

        .text-muted {
            color: #6b7280;
        }

        .divider {
            background: #e5e7eb;
            height: 1px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }

        .table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 12px;
            font-size: 14px;
        }

        .table tbody tr:hover {
            background: #f9fafb;
        }

        .alert {
            border-radius: 6px;
            padding: 12px 16px;
            border: 1px solid #e5e7eb;
            margin-bottom: 16px;
        }

        .alert.success {
            background: #f0fdf4;
            border-color: #86efac;
            color: #166534;
        }

        .alert.error {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
        }

        .stat-card .label {
            color: #6b7280;
            font-size: 14px;
            font-weight: 500;
        }

        .stat-card .value {
            font-size: 28px;
            font-weight: 700;
            margin-top: 8px;
            color: #000000;
        }

        .footer {
            border-top: 1px solid #e5e7eb;
            background: #f9fafb;
            color: #6b7280;
        }

        .link {
            color: #000000;
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .link:hover {
            border-bottom-color: #000000;
        }
    </style>
</head>

<body class="bg-white">
    <!-- Navbar -->
    <nav class="navbar sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-black rounded-md flex items-center justify-center">
                        <span class="text-white font-bold text-sm">₹</span>
                    </div>
                    <a href="/" class="text-lg font-bold text-black">Keuangan</a>
                </div>
                
                <div class="hidden md:flex items-center space-x-6">
                    @auth
                        <span class="text-sm text-muted">{{ auth()->user()->name }}</span>
                        <a href="{{ route('transactions.index') }}" class="text-sm link">Dashboard</a>
                        <a href="{{ route('ai-assistant') }}" class="text-sm link">🤖 AI Assistant</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="btn-primary text-sm px-4 py-2">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm link">Login</a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm px-4 py-2">
                            Daftar
                        </a>
                    @endauth
                </div>

                <div class="md:hidden">
                    @auth
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="btn-primary text-sm px-3 py-1">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm link">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="min-h-screen bg-white">
        <!-- Flash Messages -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
            @if ($errors->any())
                <div class="alert error mb-4">
                    <div class="font-medium mb-2">Terjadi kesalahan</div>
                    <ul class="space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert success mb-4">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        <main class="max-w-7xl mx-auto py-8">
            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer mt-16 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm">
            <p>&copy; 2026 Keuangan Harian. Semua hak dilindungi.</p>
        </div>
    </footer>
</body>

</html>
