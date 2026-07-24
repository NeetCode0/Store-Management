<x-app-layout>
    <div class="py-10 bg-slate-900 min-h-screen text-slate-100 font-sans">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <!-- Panel Informasi / Panduan Side -->
                <div class="lg:col-span-1 space-y-4">
                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/80 p-6 rounded-2xl shadow-xl">
                        <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-teal-400 mb-2">
                            <span>Informasi</span>
                        </div>
                        <h2 class="text-lg font-bold text-white">Panduan Input</h2>
                        <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                            Pastikan data nama, deskripsi, dan harga produk yang dimasukkan sudah divalidasi oleh tim audit gudang sebelum disimpan ke sistem utama.
                        </p>
                    </div>

                    <a href="{{ route('produk.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-300 hover:text-white bg-slate-800/80 hover:bg-slate-800 border border-slate-700/70 px-4 py-2.5 rounded-xl transition-all shadow-md">
                        &larr; Batalkan & Kembali ke Tabel
                    </a>
                </div>

                <!-- Form Utama Card -->
                <div class="lg:col-span-2 bg-slate-800/50 backdrop-blur-sm rounded-2xl border border-slate-700/70 shadow-xl p-6 sm:p-8">
                    <div class="border-b border-slate-700/70 pb-4 mb-6">
                        <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-teal-400 mb-1">
                            <a href="{{ route('produk.index') }}" class="hover:underline">Katalog</a>
                            <span>/</span>
                            <span>Registrasi</span>
                        </div>
                        <h3 class="text-2xl font-extrabold text-white tracking-tight">Form Entri Barang Baru</h3>
                    </div>

                    <!-- Notifikasi Error Validasi -->
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/30 rounded-xl text-rose-300 text-xs space-y-1">
                            <div class="font-bold text-rose-400 text-sm mb-1">Terjadi Kesalahan Input:</div>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('produk.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <!-- Nama Produk -->
                        <div>
                            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                                Nama Produk Resmi <span class="text-rose-400">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" autofocus required
                                class="w-full bg-slate-900/80 border border-slate-700 focus:border-teal-400 focus:ring-1 focus:ring-teal-400 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 transition-all"
                                placeholder="Contoh: Asus ROG Strix">
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                                Kategori <span class="text-rose-400">*</span>
                            </label>
                            <select name="category_id" id="category_id" required
                                class="w-full bg-slate-900/80 border border-slate-700 focus:border-teal-400 focus:ring-1 focus:ring-teal-400 rounded-xl px-4 py-2.5 text-sm text-white transition-all">
                                <option value="" disabled selected>-- Pilih Kategori --</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('category_id') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->name ?? $kategori->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Rincian Spesifikasi -->
                        <div>
                            <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                                Rincian Spesifikasi Singkat <span class="text-rose-400">*</span>
                            </label>
                            <textarea name="description" id="description" rows="3" required
                                class="w-full bg-slate-900/80 border border-slate-700 focus:border-teal-400 focus:ring-1 focus:ring-teal-400 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 transition-all"
                                placeholder="Tuliskan kelengkapan, warna, atau detail kondisi fisik...">{{ old('description') }}</textarea>
                        </div>

                        <!-- Harga / Nilai Jual -->
                        <div>
                            <label for="price" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                                Nilai Jual Satuan (IDR) <span class="text-rose-400">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-xs font-bold text-slate-400">Rp</span>
                                <input type="number" name="price" id="price" value="{{ old('price') }}" required
                                    class="w-full bg-slate-900/80 border border-slate-700 focus:border-teal-400 focus:ring-1 focus:ring-teal-400 rounded-xl pl-12 pr-4 py-2.5 text-sm text-white transition-all"
                                    placeholder="0">
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end pt-6 border-t border-slate-700/70">
                            <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-sm rounded-xl shadow-lg shadow-teal-500/20 transition-all">
                                Daftarkan Barang Baru
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>