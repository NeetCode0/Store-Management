<x-app-layout>
    <div class="py-10 bg-slate-900 min-h-screen text-slate-100 font-sans">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Top Bar Header -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 pb-6 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="p-2.5 bg-teal-500/10 text-teal-400 rounded-xl border border-teal-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-teal-400 uppercase tracking-widest">Sistem Inventaris v1.0</div>
                        <h1 class="text-2xl font-bold text-white">Ringkasan Utama</h1>
                    </div>
                </div>

                <div class="mt-4 md:mt-0 flex items-center gap-2 text-xs font-medium text-slate-400 bg-slate-800/60 px-4 py-2 rounded-lg border border-slate-700/60">
                    <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                    <span>Hari ini: <strong class="text-white">{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</strong></span>
                </div>
            </div>

            <!-- Metric Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                
                <!-- Metric 1: Total Kapitalisasi -->
                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700/70 rounded-2xl p-6 flex flex-col justify-between hover:border-teal-500/40 transition-all">
                    <div>
                        <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                            <span>Total Kapitalisasi Aset</span>
                            <span class="p-1.5 bg-teal-500/10 text-teal-400 rounded-md">IDR</span>
                        </div>
                        <div class="text-3xl font-black text-white tracking-tight">
                            Rp {{ number_format($totalKapitalisasi ?? 5255000, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-700/50 flex items-center text-xs text-slate-400">
                        <svg class="w-4 h-4 text-teal-400 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span>Sinkron otomatis dengan database produk</span>
                    </div>
                </div>

                <!-- Metric 2: Item Terdaftar -->
                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700/70 rounded-2xl p-6 flex flex-col justify-between hover:border-blue-500/40 transition-all">
                    <div>
                        <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                            <span>Item Terdaftar</span>
                            <div class="p-1.5 bg-blue-500/10 text-blue-400 rounded-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                        </div>
                        <div class="text-3xl font-black text-white tracking-tight">
                            {{ $totalProduk }} <span class="text-lg font-normal text-slate-400">Produk</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-700/50 text-xs text-slate-400">
                        Siap dikelola & diperbarui
                    </div>
                </div>

                <!-- Metric 3: Kategori Aktif -->
                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700/70 rounded-2xl p-6 flex flex-col justify-between hover:border-emerald-500/40 transition-all">
                    <div>
                        <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                            <span>Kategori Aktif</span>
                            <div class="p-1.5 bg-emerald-500/10 text-emerald-400 rounded-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                            </div>
                        </div>
                        <div class="text-3xl font-black text-white tracking-tight">
                            {{ $totalKategori }} <span class="text-lg font-normal text-slate-400">Kelompok</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-700/50 text-xs text-slate-400">
                        Pengelompokan barang aktif
                    </div>
                </div>

            </div>

            <!-- Fast-Track Actions Section -->
            <div class="bg-slate-800/30 border border-slate-800 rounded-2xl p-6">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">
                    Navigasi Manajemen Fast-Track
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Action 1 -->
                    <a href="{{ route('produk.create') }}" class="flex items-center justify-between p-4 bg-slate-800/80 hover:bg-teal-500/10 border border-slate-700/70 hover:border-teal-500/50 rounded-xl transition-all duration-200 group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-teal-500/10 text-teal-400 flex items-center justify-center font-bold text-lg group-hover:bg-teal-500 group-hover:text-slate-900 transition-colors">
                                +
                            </div>
                            <div>
                                <div class="font-semibold text-white group-hover:text-teal-300">Buka Form Tambah Barang</div>
                                <div class="text-xs text-slate-400">Input item baru ke dalam inventaris</div>
                            </div>
                        </div>
                        <span class="text-slate-500 group-hover:text-teal-400 group-hover:translate-x-1 transition-all">
                            &rarr;
                        </span>
                    </a>

                    <!-- Action 2 -->
                    <a href="{{ route('produk.index') }}" class="flex items-center justify-between p-4 bg-slate-800/80 hover:bg-teal-500/10 border border-slate-700/70 hover:border-teal-500/50 rounded-xl transition-all duration-200 group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-slate-700 text-slate-300 flex items-center justify-center group-hover:bg-teal-500 group-hover:text-slate-900 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-semibold text-white group-hover:text-teal-300">Lihat Tabel Spek & List Harga</div>
                                <div class="text-xs text-slate-400">Cek seluruh katalog dan detail barang</div>
                            </div>
                        </div>
                        <span class="text-slate-500 group-hover:text-teal-400 group-hover:translate-x-1 transition-all">
                            &rarr;
                        </span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>