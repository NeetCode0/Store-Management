<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen text-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-end md:justify-between border-b border-slate-200 pb-6 mb-8 gap-4">
                <div>
                    <h1 class="text-2xl font-light tracking-wide text-slate-900 uppercase">Katalog / <span class="font-bold text-indigo-600">Produk</span></h1>
                    <p class="text-xs text-slate-400 mt-1">Daftar inventori barang fisik gudang pusat.</p>
                </div>
                <a href="{{ route('produk.create') }}" class="px-5 py-2.5 bg-slate-900 text-white hover:bg-slate-800 text-xs font-bold uppercase tracking-widest rounded transition-all shadow-sm">
                    + Registrasi Item
                </a>
            </div>

            <div class="bg-white shadow-sm border border-slate-200/80 rounded-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-100 text-slate-500 border-b border-slate-200 text-left font-mono uppercase text-xs">
                            <th class="py-4 px-6 text-center w-12">#</th>
                            <th class="py-4 px-6">Informasi Dasar</th>
                            <th class="py-4 px-6 w-40">Klasifikasi</th>
                            <th class="py-4 px-6 text-right w-48">Nilai Satuan</th>
                            <th class="py-4 px-6 text-center w-36">Opsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($products ?? [] as $index => $item)
                        <tr class="hover:bg-slate-50/50">
                            <td class="py-5 px-6 text-center font-mono text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-5 px-6">
                                <span class="block text-base font-semibold text-slate-900">{{ $item->name }}</span>
                                <span class="block text-xs text-slate-400 font-mono mt-0.5">{{ $item->description }}</span>
                            </td>
                            <td class="py-5 px-6">
                                <span class="text-xs font-mono bg-slate-100 border border-slate-200 text-slate-600 px-2 py-1 rounded">
                                    {{ $item->kategori->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="py-5 px-6 text-right font-mono font-bold text-slate-900">
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="py-5 px-6">
                                <div class="flex items-center justify-center space-x-4 text-xs font-bold uppercase tracking-wider">
                                    <a href="{{ route('produk.edit', $item->id) }}" class="text-amber-600 hover:text-amber-700">Ubah</a>
                                    <form action="{{ route('produk.destroy', $item->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Hapus data?')" class="text-rose-600 hover:text-rose-700">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center text-slate-400 italic">
                                Belum ada berkas produk terdaftar dalam log sistem.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>