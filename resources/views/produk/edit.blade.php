<x-app-layout>
    <div class="py-10 bg-slate-900 min-h-screen text-slate-100 font-sans">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-8 pb-6 border-b border-slate-800">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-teal-400 mb-1">
                    <a href="{{ route('produk.index') }}" class="hover:underline">Katalog</a>
                    <span>/</span>
                    <span>Pembaruan Data</span>
                </div>
                <h1 class="text-3xl font-extrabold text-white tracking-tight">Edit Detail Produk</h1>
            </div>

            <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700/70 rounded-2xl p-6 sm:p-8 shadow-xl">
                <form action="{{ route('produk.update', $product->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                            Nama Produk <span class="text-rose-400">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? $product->nama) }}" required
                            class="w-full bg-slate-900/80 border border-slate-700 focus:border-teal-400 focus:ring-1 focus:ring-teal-400 rounded-xl px-4 py-2.5 text-sm text-white transition-all">
                    </div>

                    <div>
                        <label for="kategori_id" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                            Klasifikasi / Kategori <span class="text-rose-400">*</span>
                        </label>
                        <select name="kategori_id" id="kategori_id" required
                            class="w-full bg-slate-900/80 border border-slate-700 focus:border-teal-400 focus:ring-1 focus:ring-teal-400 rounded-xl px-4 py-2.5 text-sm text-white transition-all">
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id', $product->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->name ?? $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="price" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                            Nilai Satuan (Rp) <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-xs font-bold text-slate-400">Rp</span>
                            <input type="number" name="price" id="price" value="{{ old('price', $product->price ?? $product->harga) }}" required
                                class="w-full bg-slate-900/80 border border-slate-700 focus:border-teal-400 focus:ring-1 focus:ring-teal-400 rounded-xl pl-12 pr-4 py-2.5 text-sm text-white transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                            Deskripsi & Spesifikasi
                        </label>
                        <textarea name="description" id="description" rows="4"
                            class="w-full bg-slate-900/80 border border-slate-700 focus:border-teal-400 focus:ring-1 focus:ring-teal-400 rounded-xl px-4 py-2.5 text-sm text-white transition-all">{{ old('description', $product->description ?? $product->deskripsi) }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-700/50">
                        <a href="{{ route('produk.index') }}" class="px-5 py-2.5 bg-slate-800 text-slate-300 font-semibold text-sm rounded-xl border border-slate-700">
                            Batal
                        </a>
                        <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm rounded-xl shadow-lg shadow-amber-500/20">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>