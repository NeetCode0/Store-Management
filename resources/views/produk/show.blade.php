<x-app-layout>
    <div class="py-10 bg-slate-900 min-h-screen text-slate-100 font-sans">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex items-center justify-between mb-8 pb-6 border-b border-slate-800">
                <div>
                    <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-teal-400 mb-1">
                        <a href="{{ route('produk.index') }}" class="hover:underline">Katalog</a>
                        <span>/</span>
                        <span>Detail Spesifikasi</span>
                    </div>
                    <h1 class="text-3xl font-extrabold text-white tracking-tight">
                        {{ $product->name ?? $product->nama ?? 'Detail Produk' }}
                    </h1>
                </div>

                <a href="{{ route('produk.edit', $product->id) }}" class="px-4 py-2 bg-amber-500/10 hover:bg-amber-500/20 text-amber-400 border border-amber-500/30 text-xs font-bold rounded-xl">
                    Edit Item
                </a>
            </div>

            <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700/70 rounded-2xl p-6 sm:p-8 shadow-xl space-y-6">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Klasifikasi Kategori</span>
                        <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-teal-300 bg-teal-500/10 rounded-full border border-teal-500/20">
                            {{ $product->kategori->name ?? $product->kategori->nama ?? 'Umum' }}
                        </span>
                    </div>

                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-1">Nilai Satuan / Harga</span>
                        <div class="text-2xl font-extrabold text-white tracking-tight">
                            Rp {{ number_format($product->price ?? $product->harga ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <hr class="border-slate-700/50">

                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-2">Deskripsi & Spesifikasi Produk</span>
                    <div class="bg-slate-900/60 border border-slate-800 rounded-xl p-4 text-sm text-slate-300 leading-relaxed min-h-[100px]">
                        {{ $product->description ?? $product->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-700/50 flex items-center justify-between text-xs text-slate-500">
                    <a href="{{ route('produk.index') }}" class="text-teal-400 hover:underline font-medium">
                        &larr; Kembali ke daftar katalog
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>