<x-app-layout>
    <div class="py-10 bg-slate-900 min-h-screen text-slate-100 font-sans">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 pb-6 border-b border-slate-800 gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-teal-400">
                        <span>Katalog</span>
                        <span>/</span>
                        <span>Produk</span>
                    </div>
                    <h1 class="text-3xl font-extrabold text-white tracking-tight mt-1">Daftar Inventaris Produk</h1>
                    <p class="text-xs text-slate-400 mt-1">Daftar inventori barang fisik gudang pusat.</p>
                </div>

                <div>
                    <a href="{{ route('produk.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-sm rounded-xl shadow-lg shadow-teal-500/20 transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Registrasi Item</span>
                    </a>
                </div>
            </div>

            <!-- Tabel Produk Card -->
            <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700/70 rounded-2xl overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="bg-slate-800/80 text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-700/70">
                            <tr>
                                <th scope="col" class="py-4 px-6 text-center w-16">#</th>
                                <th scope="col" class="py-4 px-6">Informasi Dasar</th>
                                <th scope="col" class="py-4 px-6">Klasifikasi</th>
                                <th scope="col" class="py-4 px-6 text-right">Nilai Satuan</th>
                                <th scope="col" class="py-4 px-6 text-center w-36">Opsi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-700/50">
                            @forelse($products as $product)
                                <tr class="hover:bg-slate-800/60 transition-colors">
                                    <td class="py-4 px-6 text-center font-semibold text-slate-400">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <a href="{{ route('produk.show', $product->id) }}" class="font-bold text-white text-base hover:text-teal-400 transition-colors">
                                            {{ $product->name ?? $product->nama ?? '-' }}
                                        </a>
                                        <div class="text-xs text-slate-400 mt-0.5 line-clamp-1">
                                            {{ $product->description ?? $product->deskripsi ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-teal-300 bg-teal-500/10 rounded-full border border-teal-500/20">
                                            {{ $product->kategori->name ?? $product->kategori->nama ?? 'Umum' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right font-bold text-white tracking-wide">
                                        Rp {{ number_format($product->price ?? $product->harga ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center justify-center gap-3">
                                            <a href="{{ route('produk.edit', $product->id) }}" class="text-xs font-semibold text-amber-400 hover:text-amber-300 transition-colors">
                                                Ubah
                                            </a>
                                            <form action="{{ route('produk.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus item ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-rose-400 hover:text-rose-300 transition-colors">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-500 text-sm">
                                        Belum ada data produk terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>