@extends('layouts.head')

@section('content')
<div class="max-w-5xl mx-auto space-y-8 py-4">
    <!-- Header -->
    <div class="space-y-2">
        <h1 class="text-3xl font-bold tracking-tight">AI Financial Assistant</h1>
        <p class="text-muted-foreground text-sm">Dapatkan insight keuangan dan saran cerdas dari asisten bertenaga AI Anda.</p>
    </div>

    <!-- Tab Navigation -->
    <div class="flex space-x-8 border-b border-e5e7eb">
        <button class="tab-btn active pb-3 text-sm font-medium transition-all relative" data-tab="chat">
            Chat
        </button>
        <button class="tab-btn pb-3 text-sm font-medium text-muted hover:text-black transition-all relative" data-tab="analysis">
            Analisis
        </button>
        <button class="tab-btn pb-3 text-sm font-medium text-muted hover:text-black transition-all relative" data-tab="recommendations">
            Rekomendasi
        </button>
        <button class="tab-btn pb-3 text-sm font-medium text-muted hover:text-black transition-all relative" data-tab="advice">
            Saran
        </button>
        <button class="tab-btn pb-3 text-sm font-medium text-muted hover:text-black transition-all relative" data-tab="parser">
            Input Transaksi
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Main Content Area -->
        <div class="lg:col-span-3 space-y-6">
            <!-- Chat Tab -->
            <div id="chat" class="tab-content active">
                <div class="card bg-white border border-e5e7eb overflow-hidden shadow-sm">
                    <div class="flex flex-col h-[500px]">
                        <div id="chat-messages" class="flex-1 overflow-y-auto p-6 space-y-4">
                            <div class="flex flex-col items-center justify-center h-full text-center space-y-2 opacity-60">
                                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center border border-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400"><path d="m3 21 1.9-5.7a8.5 8.5 0 1 1 3.8 3.8z"/></svg>
                                </div>
                                <p class="text-sm">Mulai percakapan untuk mendapatkan insight keuangan</p>
                            </div>
                        </div>

                        <div class="p-4 border-t border-e5e7eb bg-white">
                            <div class="flex gap-3">
                                <input 
                                    type="text" 
                                    id="chat-input" 
                                    placeholder="Tanyakan sesuatu tentang keuangan Anda..."
                                    class="flex-1 px-4 py-2.5 bg-gray-50 border border-e5e7eb rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-black transition-all"
                                />
                                <button 
                                    id="send-chat-btn" 
                                    class="btn-primary px-5 py-2.5 rounded-md text-sm font-medium"
                                >
                                    Kirim
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Analysis Tab -->
            <div id="analysis" class="tab-content hidden">
                <div class="card p-8 bg-white border border-e5e7eb shadow-sm space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-semibold">Analisis Pengeluaran</h2>
                        <button id="load-analysis-btn" class="btn-primary px-4 py-2 text-sm rounded-md">
                            Muat Analisis
                        </button>
                    </div>
                    
                    <div id="analysis-content" class="min-h-[200px] flex flex-col justify-center border-t border-gray-50 pt-6">
                        <p class="text-center text-muted text-sm italic">Klik tombol di atas untuk menganalisis data transaksi Anda</p>
                    </div>
                </div>
            </div>

            <!-- Recommendations Tab -->
            <div id="recommendations" class="tab-content hidden">
                <div class="card p-8 bg-white border border-e5e7eb shadow-sm space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-semibold">Rekomendasi Budget</h2>
                        <button id="load-recommendations-btn" class="btn-primary px-4 py-2 text-sm rounded-md">
                            Dapatkan Rekomendasi
                        </button>
                    </div>
                    
                    <div id="recommendations-content" class="min-h-[200px] flex flex-col justify-center border-t border-gray-50 pt-6">
                        <p class="text-center text-muted text-sm italic">Dapatkan saran alokasi budget cerdas berdasarkan pola Anda</p>
                    </div>
                </div>
            </div>

            <!-- Advice Tab -->
            <div id="advice" class="tab-content hidden">
                <div class="card p-8 bg-white border border-e5e7eb shadow-sm space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-semibold">Saran Keuangan</h2>
                        <button id="load-advice-btn" class="btn-primary px-4 py-2 text-sm rounded-md">
                            Dapatkan Saran
                        </button>
                    </div>
                    
                    <div id="advice-content" class="min-h-[200px] flex flex-col justify-center border-t border-gray-50 pt-6">
                        <p class="text-center text-muted text-sm italic">Biarkan AI meninjau kesehatan finansial Anda secara keseluruhan</p>
                    </div>
                </div>
            </div>

            <!-- Transaction Parser Tab -->
            <div id="parser" class="tab-content hidden">
                <div class="card p-8 bg-white border border-e5e7eb shadow-sm space-y-8">
                    <div class="space-y-2">
                        <h2 class="text-xl font-semibold">Input Transaksi Cepat</h2>
                        <p class="text-sm text-muted">Gunakan bahasa alami untuk mencatat transaksi tanpa mengisi form manual.</p>
                    </div>

                    <div class="space-y-4">
                        <div class="space-y-2">
                            <label class="text-xs font-medium uppercase tracking-wider text-muted-foreground">
                                Deskripsi Transaksi
                            </label>
                            <input 
                                type="text" 
                                id="parser-input" 
                                placeholder="Contoh: Saya membeli kopi seharga 35 ribu di Starbucks pagi tadi"
                                class="w-full px-4 py-3 bg-gray-50 border border-e5e7eb rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-black transition-all"
                            />
                        </div>

                        <button 
                            id="parse-btn" 
                            class="btn-primary px-6 py-3 w-full rounded-md font-medium text-sm transition-transform active:scale-[0.98]"
                        >
                            Analisis & Proses
                        </button>

                        <div id="parser-result" class="empty:hidden pt-4 border-t border-gray-100">
                            <!-- Result will appear here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar / Quick Actions -->
        <div class="space-y-4">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground px-1">Aksi Cepat</h3>
            <div class="grid grid-cols-1 gap-3">
                <button onclick="switchTab('chat')" class="flex items-center justify-between p-4 bg-white border border-e5e7eb rounded-lg hover:border-black transition-colors text-left group">
                    <div class="space-y-0.5">
                        <span class="text-sm font-medium block">Tanya AI</span>
                        <span class="text-[11px] text-muted leading-tight block">Konsultasi keuangan instan</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 group-hover:text-black transition-colors"><path d="m9 18 6-6-6-6"/></svg>
                </button>

                <button onclick="switchTab('parser')" class="flex items-center justify-between p-4 bg-white border border-e5e7eb rounded-lg hover:border-black transition-colors text-left group">
                    <div class="space-y-0.5">
                        <span class="text-sm font-medium block">Input Cepat</span>
                        <span class="text-[11px] text-muted leading-tight block">Catat transaksi via teks</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 group-hover:text-black transition-colors"><path d="m9 18 6-6-6-6"/></svg>
                </button>

                <button onclick="switchTab('analysis')" class="flex items-center justify-between p-4 bg-white border border-e5e7eb rounded-lg hover:border-black transition-colors text-left group">
                    <div class="space-y-0.5">
                        <span class="text-sm font-medium block">Lihat Insight</span>
                        <span class="text-[11px] text-muted leading-tight block">Analisis pola belanja</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-400 group-hover:text-black transition-colors"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>

            <div class="p-4 bg-gray-50 border border-dashed border-gray-200 rounded-lg mt-6">
                <p class="text-[11px] text-muted-foreground leading-relaxed">
                    AI Financial Assistant menggunakan data transaksi Anda untuk memberikan saran. Semua data dienkripsi dan diproses secara aman.
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    .tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        height: 2px;
        background-color: black;
    }

    .tab-btn.active {
        color: black;
    }

    .tab-content {
        animation: fadeIn 0.3s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .chat-message {
        @apply p-4 rounded-lg max-w-[85%] text-sm leading-relaxed;
    }

    .chat-message.user {
        @apply bg-black text-white ml-auto rounded-br-none shadow-sm;
    }

    .chat-message.ai {
        @apply bg-gray-100 text-black rounded-bl-none border border-gray-200 shadow-sm;
    }

    .loading {
        @apply opacity-50 pointer-events-none;
    }
</style>

<script>
    // Tab switching
    function switchTab(tabName) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-btn').forEach(el => {
            el.classList.remove('active', 'text-black');
            el.classList.add('text-muted');
        });
        
        document.getElementById(tabName).classList.remove('hidden');
        const activeBtn = document.querySelector(`[data-tab="${tabName}"]`);
        if (activeBtn) {
            activeBtn.classList.add('active', 'text-black');
            activeBtn.classList.remove('text-muted');
        }
    }

    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            switchTab(btn.dataset.tab);
        });
    });

    // Chat functionality
    document.getElementById('send-chat-btn')?.addEventListener('click', async () => {
        const input = document.getElementById('chat-input');
        const message = input.value.trim();
        
        if (!message) return;

        // Clear welcome message if it's the first message
        const messagesDiv = document.getElementById('chat-messages');
        if (messagesDiv.querySelector('.opacity-60')) {
            messagesDiv.innerHTML = '';
        }

        // Add user message
        const userMsg = document.createElement('div');
        userMsg.className = 'chat-message user';
        userMsg.textContent = message;
        messagesDiv.appendChild(userMsg);
        input.value = '';
        messagesDiv.scrollTop = messagesDiv.scrollHeight;

        // Send to AI
        try {
            const response = await fetch('{{ route("ai.chat") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message })
            });

            const data = await response.json();

            if (data.success) {
                const aiMsg = document.createElement('div');
                aiMsg.className = 'chat-message ai';
                aiMsg.textContent = data.response;
                messagesDiv.appendChild(aiMsg);
            } else {
                const errorMsg = document.createElement('div');
                errorMsg.className = 'text-center text-xs text-red-500 py-2';
                errorMsg.textContent = 'Error: ' + (data.error || 'Unknown error');
                messagesDiv.appendChild(errorMsg);
            }
        } catch (error) {
            const errorMsg = document.createElement('div');
            errorMsg.className = 'text-center text-xs text-red-500 py-2';
            errorMsg.textContent = 'Error: ' + error.message;
            messagesDiv.appendChild(errorMsg);
        }

        messagesDiv.scrollTop = messagesDiv.scrollHeight;
    });

    // Analysis
    document.getElementById('load-analysis-btn')?.addEventListener('click', async () => {
        const btn = document.getElementById('load-analysis-btn');
        const content = document.getElementById('analysis-content');
        
        btn.disabled = true;
        btn.innerHTML = '<span class="flex items-center gap-2"><svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...</span>';

        try {
            const response = await fetch('{{ route("ai.spending-analysis") }}');
            const data = await response.json();

            if (data.success) {
                content.innerHTML = `
                    <div class="space-y-8">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div class="space-y-1">
                                <div class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Total Pemasukan</div>
                                <div class="text-xl font-semibold text-black">
                                    Rp ${data.stats.total_income.toLocaleString('id-ID')}
                                </div>
                            </div>
                            <div class="space-y-1">
                                <div class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Total Pengeluaran</div>
                                <div class="text-xl font-semibold text-black">
                                    Rp ${data.stats.total_expense.toLocaleString('id-ID')}
                                </div>
                            </div>
                            <div class="space-y-1">
                                <div class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Transaksi</div>
                                <div class="text-xl font-semibold">${data.stats.transaction_count}</div>
                            </div>
                            <div class="space-y-1">
                                <div class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Rata-rata</div>
                                <div class="text-xl font-semibold">
                                    Rp ${Math.round(data.stats.average_transaction).toLocaleString('id-ID')}
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 border border-gray-100 p-6 rounded-lg space-y-4">
                            <h3 class="text-sm font-bold flex items-center gap-2 uppercase tracking-wider">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
                                AI Insights
                            </h3>
                            <p class="text-sm leading-relaxed text-gray-700 whitespace-pre-wrap">${data.insights}</p>
                        </div>
                    </div>
                `;
            } else {
                content.innerHTML = `<div class="text-red-600 text-center py-8 text-sm">Error: ${data.error}</div>`;
            }
        } catch (error) {
            content.innerHTML = `<div class="text-red-600 text-center py-8 text-sm">Error: ${error.message}</div>`;
        }

        btn.disabled = false;
        btn.textContent = 'Muat Analisis';
    });

    // Budget Recommendations
    document.getElementById('load-recommendations-btn')?.addEventListener('click', async () => {
        const btn = document.getElementById('load-recommendations-btn');
        const content = document.getElementById('recommendations-content');
        
        btn.disabled = true;
        btn.innerHTML = '⏳ Memproses...';

        try {
            const response = await fetch('{{ route("ai.budget-recommendations") }}');
            const data = await response.json();

            if (data.success) {
                content.innerHTML = `
                    <div class="bg-gray-50 border border-gray-100 p-6 rounded-lg space-y-4">
                        <h3 class="text-sm font-bold uppercase tracking-wider">Rekomendasi Alokasi</h3>
                        <p class="text-sm leading-relaxed text-gray-700 whitespace-pre-wrap">${data.recommendations}</p>
                    </div>
                `;
            } else {
                content.innerHTML = `<div class="text-red-600 text-center py-8 text-sm">Error: ${data.error}</div>`;
            }
        } catch (error) {
            content.innerHTML = `<div class="text-red-600 text-center py-8 text-sm">Error: ${error.message}</div>`;
        }

        btn.disabled = false;
        btn.textContent = 'Dapatkan Rekomendasi';
    });

    // Financial Advice
    document.getElementById('load-advice-btn')?.addEventListener('click', async () => {
        const btn = document.getElementById('load-advice-btn');
        const content = document.getElementById('advice-content');
        
        btn.disabled = true;
        btn.innerHTML = '⏳ Memproses...';

        try {
            const response = await fetch('{{ route("ai.financial-advice") }}');
            const data = await response.json();

            if (data.success) {
                content.innerHTML = `
                    <div class="bg-gray-50 border border-gray-100 p-6 rounded-lg space-y-4">
                        <h3 class="text-sm font-bold uppercase tracking-wider">Saran Finansial</h3>
                        <p class="text-sm leading-relaxed text-gray-700 whitespace-pre-wrap">${data.advice}</p>
                    </div>
                `;
            } else {
                content.innerHTML = `<div class="text-red-600 text-center py-8 text-sm">Error: ${data.error}</div>`;
            }
        } catch (error) {
            content.innerHTML = `<div class="text-red-600 text-center py-8 text-sm">Error: ${error.message}</div>`;
        }

        btn.disabled = false;
        btn.textContent = 'Dapatkan Saran';
    });

    // Transaction Parser
    document.getElementById('parse-btn')?.addEventListener('click', async () => {
        const input = document.getElementById('parser-input').value.trim();
        const result = document.getElementById('parser-result');

        if (!input) {
            alert('Silakan masukkan deskripsi transaksi');
            return;
        }

        result.innerHTML = '<div class="text-center py-8 text-sm text-muted">⏳ Menganalisis kalimat Anda...</div>';

        try {
            const response = await fetch('{{ route("ai.parse-transaction") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ input })
            });

            const data = await response.json();

            if (data.success && data.parsed_data) {
                const parsed = data.parsed_data;
                result.innerHTML = `
                    <div class="bg-gray-50 border border-gray-100 p-6 rounded-lg space-y-6">
                        <div class="flex justify-between items-center border-b border-gray-200 pb-4">
                            <h3 class="font-semibold">Konfirmasi Data</h3>
                            <span class="text-[10px] bg-black text-white px-2 py-0.5 rounded-full uppercase tracking-tighter">
                                AI Confidence: ${Math.round((parsed.confidence || 0) * 100)}%
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold uppercase text-muted-foreground">Jumlah (IDR)</label>
                                <input type="number" value="${parsed.amount || ''}" class="w-full px-3 py-2 border border-gray-200 rounded text-sm focus:ring-1 focus:ring-black" id="conf-amount">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold uppercase text-muted-foreground">Tipe</label>
                                <select class="w-full px-3 py-2 border border-gray-200 rounded text-sm focus:ring-1 focus:ring-black" id="conf-type">
                                    <option value="income" ${parsed.type === 'income' ? 'selected' : ''}>Pemasukan</option>
                                    <option value="expense" ${parsed.type === 'expense' ? 'selected' : ''}>Pengeluaran</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold uppercase text-muted-foreground">Kategori</label>
                                <input type="text" value="${parsed.category || ''}" class="w-full px-3 py-2 border border-gray-200 rounded text-sm focus:ring-1 focus:ring-black" id="conf-category">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-bold uppercase text-muted-foreground">Tanggal</label>
                                <input type="date" value="${parsed.date || new Date().toISOString().split('T')[0]}" class="w-full px-3 py-2 border border-gray-200 rounded text-sm focus:ring-1 focus:ring-black" id="conf-date">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-bold uppercase text-muted-foreground">Deskripsi</label>
                            <input type="text" value="${parsed.description || ''}" class="w-full px-3 py-2 border border-gray-200 rounded text-sm focus:ring-1 focus:ring-black" id="conf-description">
                        </div>

                        <div class="pt-4 flex gap-3">
                            <button onclick="confirmTransaction()" class="btn-primary px-6 py-2.5 flex-1 rounded text-sm font-medium">
                                Simpan Transaksi
                            </button>
                            <button onclick="document.getElementById('parser-input').value = ''; document.getElementById('parser-result').innerHTML = ''" class="btn-outline px-6 py-2.5 flex-1 rounded text-sm font-medium">
                                Batalkan
                            </button>
                        </div>
                    </div>
                `;
            } else {
                result.innerHTML = `<div class="text-red-600 text-center py-8 text-sm">Error: ${data.error || 'Gagal memproses kalimat'}</div>`;
            }
        } catch (error) {
            result.innerHTML = `<div class="text-red-600 text-center py-8 text-sm">Error: ${error.message}</div>`;
        }
    });

    async function confirmTransaction() {
        const amount = document.getElementById('conf-amount').value;
        const type = document.getElementById('conf-type').value;
        const category = document.getElementById('conf-category').value;
        const date = document.getElementById('conf-date').value;
        const description = document.getElementById('conf-description').value;

        if (!amount || !type || !category || !date) {
            alert('Silakan isi semua field yang diperlukan');
            return;
        }

        try {
            const response = await fetch('{{ route("ai.confirm-transaction") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    amount: parseFloat(amount),
                    type,
                    category,
                    date,
                    description
                })
            });

            const data = await response.json();

            if (data.success) {
                alert('✅ Transaksi berhasil disimpan!');
                document.getElementById('parser-input').value = '';
                document.getElementById('parser-result').innerHTML = '';
                setTimeout(() => window.location.href = '{{ route("transactions.index") }}', 1000);
            } else {
                alert('Error: ' + (data.error || 'Unknown error'));
            }
        } catch (error) {
            alert('Error: ' + error.message);
        }
    }

    // Allow Enter key in chat
    document.getElementById('chat-input')?.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            document.getElementById('send-chat-btn').click();
        }
    });
</script>

@endsection
