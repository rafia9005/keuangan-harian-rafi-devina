@extends('layouts.head')

@section('content')
<div class="bg-white font-sans text-slate-950 antialiased selection:bg-slate-900 selection:text-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Hero Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center py-12 md:py-24">
            <div class="flex flex-col space-y-8 animate-in fade-in slide-in-from-bottom-8 duration-1000">
                <div class="inline-flex items-center w-fit rounded-full border border-black/[0.08] bg-white px-3 py-1 text-[13px] font-medium text-slate-600 shadow-sm">
                    <span class="flex h-1.5 w-1.5 rounded-full bg-black mr-2 animate-pulse"></span>
                    Baru: Analisis Pengeluaran AI v2.0
                </div>
                
                <div class="space-y-4">
                    <h1 class="text-5xl md:text-7xl font-bold tracking-tighter text-black leading-[0.95] lg:max-w-[1.1em]">
                        Kelola uang <br/>
                        <span class="text-slate-400">dengan presisi.</span>
                    </h1>
                    <p class="text-lg md:text-xl text-slate-500 max-w-[480px] leading-relaxed font-normal">
                        Aplikasi manajemen keuangan personal dengan desain minimalis. Pantau setiap rupiah tanpa kebisingan fitur yang tidak perlu.
                    </p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    @auth
                        <a href="{{ route('transactions.index') }}" class="inline-flex h-12 items-center justify-center rounded-md bg-black px-8 text-sm font-semibold text-white shadow-lg shadow-black/5 transition-all hover:bg-black/90 hover:-translate-y-0.5 active:translate-y-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-black">
                            Buka Dashboard
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex h-12 items-center justify-center rounded-md bg-black px-8 text-sm font-semibold text-white shadow-lg shadow-black/5 transition-all hover:bg-black/90 hover:-translate-y-0.5 active:translate-y-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-black">
                            Mulai Gratis Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex h-12 items-center justify-center rounded-md border border-black/[0.08] bg-white px-8 text-sm font-semibold text-black shadow-sm transition-all hover:bg-slate-50 hover:border-black/[0.15] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-black">
                            Demo Aplikasi
                        </a>
                    @endauth
                </div>

                <div class="flex items-center gap-6 text-[13px] text-slate-400 font-medium">
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-black"><path d="M20 6 9 17l-5-5"/></svg>
                        Gratis Selamanya
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-black"><path d="M20 6 9 17l-5-5"/></svg>
                        Keamanan Bank-grade
                    </div>
                </div>
            </div>

            <!-- Interactive Dashboard Mockup -->
            <div class="relative perspective-1000 animate-in fade-in zoom-in duration-1000 delay-300">
                <!-- Decorative Glows -->
                <div class="absolute -top-20 -right-20 w-64 h-64 bg-slate-200/50 rounded-full blur-[100px] pointer-events-none"></div>
                <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-slate-300/30 rounded-full blur-[100px] pointer-events-none"></div>

                <div class="relative group">
                    <!-- Main Card -->
                    <div class="relative bg-white rounded-xl border border-black/[0.08] shadow-[0_20px_50px_rgba(0,0,0,0.1)] overflow-hidden transition-all duration-500 group-hover:shadow-[0_40px_80px_rgba(0,0,0,0.12)] group-hover:-translate-y-2">
                        <!-- Dashboard Header -->
                        <div class="h-12 border-b border-black/[0.04] px-5 flex items-center justify-between bg-slate-50/50">
                            <div class="flex gap-1.5">
                                <div class="w-2.5 h-2.5 rounded-full bg-black/10"></div>
                                <div class="w-2.5 h-2.5 rounded-full bg-black/10"></div>
                                <div class="w-2.5 h-2.5 rounded-full bg-black/10"></div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="h-4 w-20 bg-black/5 rounded-full"></div>
                                <div class="h-6 w-6 rounded-full bg-black/10"></div>
                            </div>
                        </div>

                        <!-- Dashboard Content -->
                        <div class="p-6 space-y-8">
                            <!-- Balance -->
                            <div class="space-y-1.5">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Saldo Tersedia</span>
                                <div class="flex items-baseline gap-2">
                                    <h3 class="text-4xl font-bold tracking-tighter">Rp 12.450.000</h3>
                                    <span class="text-xs font-bold text-emerald-500 bg-emerald-50 px-1.5 py-0.5 rounded">+12%</span>
                                </div>
                            </div>

                            <!-- Tiny Charts Grid -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-4 rounded-lg border border-black/[0.04] bg-slate-50/30 space-y-3">
                                    <div class="flex justify-between items-center">
                                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 7-7 7 7M12 19V5"/></svg>
                                        </div>
                                        <div class="h-1.5 w-12 bg-black/5 rounded-full"></div>
                                    </div>
                                    <div>
                                        <p class="text-[11px] font-medium text-slate-500">Pemasukan</p>
                                        <p class="text-lg font-bold">Rp 8.200k</p>
                                    </div>
                                </div>
                                <div class="p-4 rounded-lg border border-black/[0.04] bg-slate-50/30 space-y-3">
                                    <div class="flex justify-between items-center">
                                        <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m19 12-7 7-7-7M12 5v14"/></svg>
                                        </div>
                                        <div class="h-1.5 w-12 bg-black/5 rounded-full"></div>
                                    </div>
                                    <div>
                                        <p class="text-[11px] font-medium text-slate-500">Pengeluaran</p>
                                        <p class="text-lg font-bold">Rp 3.450k</p>
                                    </div>
                                </div>
                            </div>

                            <!-- List items -->
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Aktivitas Terakhir</span>
                                    <span class="text-[11px] font-bold text-black hover:underline cursor-pointer">Lihat Semua</span>
                                </div>
                                <div class="space-y-3">
                                    @foreach([
                                        ['Coffee Shop', 'Makan & Minum', '-Rp 45.000', 'text-slate-900'],
                                        ['Gaji April', 'Pendapatan', '+Rp 7.500.000', 'text-emerald-600'],
                                        ['Netflix', 'Hiburan', '-Rp 186.000', 'text-slate-900']
                                    ] as [$name, $cat, $val, $color])
                                    <div class="flex items-center justify-between group/item cursor-default">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-lg bg-black/[0.03] border border-black/[0.03] flex items-center justify-center font-bold text-xs">
                                                {{ substr($name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold leading-none">{{ $name }}</p>
                                                <p class="text-[11px] text-slate-400 mt-1">{{ $cat }}</p>
                                            </div>
                                        </div>
                                        <p class="text-sm font-bold {{ $color }}">{{ $val }}</p>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Detail Card -->
                    <div class="absolute -right-8 bottom-12 w-48 bg-black p-4 rounded-xl shadow-2xl transition-all duration-500 delay-100 group-hover:translate-x-4 group-hover:-translate-y-4 hidden md:block">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                            <span class="text-[10px] text-white/60 font-medium uppercase tracking-widest">Tabungan</span>
                        </div>
                        <p class="text-white text-xl font-bold tracking-tight">Rp 24.0M</p>
                        <div class="mt-3 h-1 w-full bg-white/10 rounded-full overflow-hidden">
                            <div class="h-full w-2/3 bg-emerald-500 rounded-full"></div>
                        </div>
                        <p class="mt-2 text-[10px] text-white/40">Target: Rp 35.0M</p>
                    </div>

                    <!-- Floating Icon -->
                    <div class="absolute -left-10 top-1/4 w-14 h-14 bg-white rounded-2xl shadow-xl border border-black/[0.05] flex items-center justify-center text-2xl transition-all duration-500 group-hover:-translate-x-3 hidden md:flex">
                        📈
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div id="stats" class="py-24 border-y border-black/[0.04]">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center">
                <div class="space-y-2">
                    <p class="text-4xl font-bold tracking-tighter">10K+</p>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Pengguna Aktif</p>
                </div>
                <div class="space-y-2">
                    <p class="text-4xl font-bold tracking-tighter">50M+</p>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Dana Terkelola</p>
                </div>
                <div class="space-y-2">
                    <p class="text-4xl font-bold tracking-tighter">99.9%</p>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Akurasi Data</p>
                </div>
                <div class="space-y-2">
                    <p class="text-4xl font-bold tracking-tighter">4.9/5</p>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Rating App Store</p>
                </div>
            </div>
        </div>

        <!-- Features Grid -->
        <div id="features" class="py-24 md:py-32">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-4">
                <div class="max-w-xl space-y-4">
                    <h2 class="text-[13px] font-bold text-black uppercase tracking-[0.2em]">Fitur Utama</h2>
                    <p class="text-3xl md:text-5xl font-bold tracking-tighter leading-[0.95]">Didesain untuk kejelasan dan kecepatan.</p>
                </div>
                <p class="text-slate-500 max-w-xs text-sm leading-relaxed">Kami membuang semua kompleksitas agar Anda bisa fokus pada hal yang benar-benar penting.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-px bg-black/[0.08] border border-black/[0.08] rounded-2xl overflow-hidden shadow-sm">
                @foreach([
                    ['💵', 'Input Transaksi Kilat', 'Cukup hitungan detik untuk mencatat pengeluaran Anda dengan kategori otomatis yang cerdas.'],
                    ['📊', 'Dashboard Real-time', 'Visualisasi saldo dan arus kas yang diperbarui seketika. Pantau kesehatan finansial dalam sekejap.'],
                    ['📈', 'Analisis Mendalam', 'Pahami ke mana uang Anda pergi dengan laporan detail dan tren bulanan yang mudah dimengerti.'],
                    ['🔒', 'Privasi Prioritas Utama', 'Data Anda dienkripsi penuh. Kami tidak akan pernah menjual informasi finansial Anda kepada siapapun.'],
                    ['📱', 'Sinkronisasi Cloud', 'Akses data Anda dari perangkat apa pun secara real-time. Data selalu up-to-date di mana pun Anda berada.'],
                    ['⚡', 'Ultra Responsif', 'Tanpa loading lama. Pengalaman pengguna yang mulus dan cepat seperti aplikasi desktop native.']
                ] as [$icon, $title, $desc])
                <div class="bg-white p-8 group transition-colors hover:bg-slate-50">
                    <div class="w-12 h-12 rounded-xl bg-slate-50 border border-black/[0.05] flex items-center justify-center text-2xl mb-6 transition-transform group-hover:scale-110 group-hover:rotate-3 duration-300">
                        {{ $icon }}
                    </div>
                    <h3 class="text-lg font-bold mb-3 tracking-tight">{{ $title }}</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Testimonial/Quote -->
        <div class="py-24 text-center max-w-3xl mx-auto space-y-8">
            <div class="flex justify-center gap-1">
                @for($i=0; $i<5; $i++)
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="text-black"><path d="M12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                @endfor
            </div>
            <p class="text-2xl md:text-3xl font-medium tracking-tight text-black leading-snug">
                "Satu-satunya aplikasi keuangan yang tidak membuat saya pusing. Desainnya sangat bersih dan fungsinya sangat tepat sasaran."
            </p>
            <div class="flex items-center justify-center gap-3">
                <div class="w-10 h-10 rounded-full bg-slate-200"></div>
                <div class="text-left">
                    <p class="text-sm font-bold leading-none text-black">Rafi Dewantoro</p>
                    <p class="text-[11px] text-slate-500 mt-1 uppercase tracking-widest font-bold">Product Designer</p>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="py-24">
            <div class="relative overflow-hidden rounded-[2rem] bg-black px-6 py-20 text-center shadow-2xl sm:px-12">
                <!-- Subtle Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-tr from-white/[0.05] to-transparent pointer-events-none"></div>
                
                <div class="relative z-10 space-y-10">
                    <h2 class="mx-auto max-w-2xl text-4xl font-bold tracking-tighter text-white sm:text-6xl">
                        Mulai kendali finansial Anda hari ini.
                    </h2>
                    <p class="mx-auto max-w-xl text-lg text-slate-400 font-medium">
                        Bergabunglah dengan ribuan orang yang telah menyederhanakan cara mereka mengelola uang.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        @auth
                            <a href="{{ route('transactions.index') }}" class="h-14 inline-flex items-center justify-center rounded-xl bg-white px-10 text-base font-bold text-black shadow-lg transition-all hover:bg-slate-100 hover:-translate-y-1">
                                Kembali ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="h-14 inline-flex items-center justify-center rounded-xl bg-white px-10 text-base font-bold text-black shadow-lg transition-all hover:bg-slate-100 hover:-translate-y-1">
                                Buat Akun Gratis
                            </a>
                            <a href="#" class="h-14 inline-flex items-center justify-center rounded-xl bg-black border border-white/20 px-10 text-base font-bold text-white transition-all hover:bg-white/5">
                                Pelajari Lebih Lanjut
                            </a>
                        @endauth
                    </div>
                </div>
                
                <!-- Decorative element -->
                <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-white/[0.03] blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-white/[0.03] blur-3xl"></div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div id="faq" class="max-w-3xl mx-auto py-24">
            <div class="text-center mb-16 space-y-4">
                <h2 class="text-3xl font-bold tracking-tighter">Sering Ditanyakan</h2>
                <p class="text-slate-500 text-sm">Segala hal yang perlu Anda ketahui tentang Keuangan Harian.</p>
            </div>

            <div class="space-y-3">
                @foreach([
                    ['Apakah aplikasi ini benar-benar gratis?', 'Ya, Keuangan Harian gratis selamanya dengan semua fitur tersedia. Kami berkomitmen untuk membantu setiap orang mengelola keuangan mereka dengan lebih baik tanpa hambatan biaya.'],
                    ['Seberapa aman data finansial saya?', 'Data Anda disimpan dengan enkripsi tingkat tinggi (AES-256). Kami melakukan backup harian secara otomatis dan mengikuti standar keamanan industri terbaik untuk menjaga privasi finansial Anda.'],
                    ['Apakah bisa diakses dari smartphone?', 'Tentu. Keuangan Harian adalah Progressive Web App yang dioptimalkan sepenuhnya untuk perangkat mobile. Anda dapat mengaksesnya via browser di HP dengan pengalaman yang mulus.'],
                    ['Berapa lama waktu setup awal?', 'Kurang dari 2 menit. Daftarkan email, verifikasi, dan Anda bisa langsung mencatat transaksi pertama. Tidak perlu konfigurasi bank yang rumit.']
                ] as [$q, $a])
                <details class="group rounded-xl border border-black/[0.06] bg-white transition-all [&_summary::-webkit-details-marker]:hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-6 text-black">
                        <h3 class="text-base font-bold tracking-tight">{{ $q }}</h3>
                        <div class="shrink-0 transition-transform group-open:-rotate-180">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                    </summary>
                    <div class="px-6 pb-6 pt-0">
                        <p class="text-sm leading-relaxed text-slate-500 font-medium">{{ $a }}</p>
                    </div>
                </details>
                @endforeach
            </div>
        </div>

        <footer class="py-12 border-t border-black/[0.04] flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 bg-black rounded flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <span class="text-sm font-bold tracking-tight">KeuanganHarian.</span>
            </div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">© {{ date('Y') }} Dibangun dengan Integritas.</p>
            <div class="flex items-center gap-6">
                <a href="#" class="text-[11px] font-bold text-slate-400 hover:text-black uppercase tracking-widest transition-colors">Privacy</a>
                <a href="#" class="text-[11px] font-bold text-slate-400 hover:text-black uppercase tracking-widest transition-colors">Terms</a>
                <a href="#" class="text-[11px] font-bold text-slate-400 hover:text-black uppercase tracking-widest transition-colors">Twitter</a>
            </div>
        </footer>
    </div>
</div>

<style>
    @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slide-in-from-bottom-8 { from { transform: translateY(2rem); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes zoom-in { from { transform: scale(0.95); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    
    .animate-in { animation-fill-mode: forwards; }
    .fade-in { animation-name: fade-in; }
    .slide-in-from-bottom-8 { animation-name: slide-in-from-bottom-8; }
    .zoom-in { animation-name: zoom-in; }
    .delay-300 { animation-delay: 300ms; }
    
    .perspective-1000 { perspective: 1000px; }
    
    html { scroll-behavior: smooth; }
</style>
@endsection
