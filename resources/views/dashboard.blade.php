<x-app-layout>
    <div class="py-12 bg-slate-900 min-h-screen text-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="border-b border-slate-800 pb-8 mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest">Sistem Inventaris v1.0</span>
                    <h1 class="text-4xl font-black text-white tracking-tight mt-1">Ringkasan Utama</h1>
                </div>
                <div class="text-sm text-slate-400">
                    Hari ini: <span class="text-slate-200 font-semibold">Jumat, {{ date('d M Y') }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
                <div class="lg:col-span-2 bg-gradient-to-br from-indigo-900 to-slate-800 p-8 rounded-3xl border border-indigo-500/20 shadow-2xl relative overflow-hidden">
                    <div class="absolute -right-10 -bottom-10 opacity-10 text-white">
                        <svg class="w-60 h-60" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l10 5v10l-10 5-10-5V7l10-5z"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-indigo-300 uppercase tracking-wider">Total Nilai Kapitalisasi Aset</p>
                    <h3 class="text-4xl sm:text-5xl font-black text-white mt-4">Rp {{ number_format($totalNilaiInventaris, 0, ',', '.') }}</h3>
                    <p class="text-xs text-indigo-200/70 mt-6 flex items-center">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 mr-2 animate-pulse"></span>
                        Sinkronisasi otomatis dengan database produk toko Anda
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-6">
                    <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700/50 flex items-center space-x-4">
                        <div class="p-3 bg-indigo-500/10 text-indigo-400 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-400 uppercase">Item Terdaftar</p>
                            <h4 class="text-2xl font-bold text-white mt-1">{{ $totalProduk }} Produk</h4>
                        </div>
                    </div>

                    <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700/50 flex items-center space-x-4">
                        <div class="p-3 bg-emerald-500/10 text-emerald-400 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-400 uppercase">Kategori Aktif</p>
                            <h4 class="text-2xl font-bold text-white mt-1">{{ $totalKategori }} Kelompok</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-slate-800/40 border border-slate-800 p-8 rounded-3xl">
                <h2 class="text-lg font-bold text-slate-300 mb-6">Navigasi Manajemen Fast-Track</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="{{ route('produk.create') }}" class="p-4 bg-slate-800 hover:bg-slate-700/70 border border-slate-700/60 rounded-xl flex items-center justify-between group transition-all">
                        <span class="text-sm font-semibold group-hover:text-indigo-400 transition-colors">Buka Form Tambah Barang</span>
                        <span class="text-slate-500 group-hover:text-indigo-400 transition-colors">&rarr;</span>
                    </a>
                    <a href="{{ route('produk.index') }}" class="p-4 bg-slate-800 hover:bg-slate-700/70 border border-slate-700/60 rounded-xl flex items-center justify-between group transition-all">
                        <span class="text-sm font-semibold group-hover:text-indigo-400 transition-colors">Lihat Tabel Spek & List Harga</span>
                        <span class="text-slate-500 group-hover:text-indigo-400 transition-colors">&rarr;</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>