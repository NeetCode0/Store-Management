<x-app-layout>
    <div class="py-12 bg-emerald-50/30 min-h-screen text-slate-800">
        <div class="max-w-5xl mx-auto px-4">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                <div class="lg:col-span-1 space-y-4">
                    <div class="bg-gradient-to-br from-emerald-800 to-teal-900 text-emerald-100 p-6 rounded-2xl shadow-md">
                        <h2 class="text-lg font-bold text-white">Panduan Input</h2>
                        <p class="text-xs text-emerald-200/80 mt-2 leading-relaxed">
                            Pastikan data nama, deskripsi, dan harga produk yang dimasukkan sudah divalidasi oleh tim audit gudang sebelum disimpan ke sistem utama.
                        </p>
                    </div>
                    <a href="{{ route('produk.index') }}" class="inline-flex items-center text-xs font-bold text-emerald-700 hover:text-emerald-800 bg-emerald-100/60 px-4 py-2 rounded-xl transition-all">
                        &larr; Batalkan & Kembali ke Tabel
                    </a>
                </div>

                <div class="lg:col-span-2 bg-white rounded-2xl border border-emerald-100 shadow-xl p-6 sm:p-8">
                    <div class="border-b border-slate-100 pb-4 mb-6">
                        <h3 class="text-lg font-bold text-slate-900">Form Entri Barang Baru</h3>
                    </div>

                    <form action="{{ route('produk.store') }}" method="POST" class="space-y-5">
                        @csrf
                        
                        <div>
                            <x-form-input name="name" label="Nama Produk Resmi" placeholder="Contoh: Asus ROG Strix" :value="old('name')" autofocus="true" required="true"/>
                        </div>

                        <div>
                            <x-form-select name="category_id" label="Kategori" :options="$kategoris->pluck('name', 'id')" :value="old('category_id')" required="true"/>
                        </div>

                        <div>
                            <x-form-textarea name="description" label="Rincian Spesifikasi Singkat" placeholder="Tuliskan kelengkapan, warna, atau detail kondisi fisik..." :value="old('description')" rows="3" required="true"/>
                        </div>

                        <div>
                            <x-form-input type="number" name="price" label="Nilai Jual Satuan (IDR)" placeholder="0" :value="old('price')" required="true"/>
                        </div>

                        <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-100">
                            <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-emerald-600/20 transition-all">
                                Daftarkan Barang Baru
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>