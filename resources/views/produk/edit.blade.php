<x-app-layout>
    <div class="py-12 bg-amber-50/20 min-h-screen text-slate-800">
        <div class="max-w-2xl mx-auto px-4">

            <div class="bg-amber-50 border border-amber-200 p-4 rounded-xl mb-6 flex items-start space-x-3">
                <span class="text-amber-600 text-lg">⚠️</span>
                <p class="text-xs text-amber-800 leading-relaxed">
                    <strong class="font-bold">Mode Modifikasi:</strong> Anda sedang merubah data rekam produk yang sudah ada di database. Perubahan ini akan langsung memengaruhi laporan inventaris.
                </p>
            </div>

            <div class="bg-white border border-amber-100 shadow-2xl rounded-2xl overflow-hidden">
                <div class="p-6 bg-gradient-to-r from-amber-500 to-orange-500 text-white">
                    <h2 class="text-xl font-bold">Ubah Integritas Data</h2>
                    <p class="text-xs text-amber-100 mt-1">ID Produk: #{{ $product->id }}</p>
                </div>

                <form action="{{ route('produk.update', $product->id) }}" method="POST" class="p-6 sm:p-8 space-y-6">
                    @csrf @method('PUT')
                    
                    <div class="space-y-4">
                        <x-form-input name="name" label="Nama Produk" :value="old('name', $product->name)" required="true"/>
                        <x-form-select name="category_id" label="Kategori Terpilih" :options="$kategoris->pluck('name', 'id')" :value="old('kategori_id', $product->kategori_id)" required="true"/>
                        <x-form-textarea name="description" label="Deskripsi Terbaru" :value="old('description', $product->description)" rows="4" required="true"/>
                        <x-form-input type="number" name="price" label="Harga Terkini" :value="old('price', $product->price)" required="true"/>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-slate-100 mt-6">
                        <a href="{{ route('produk.index') }}" class="text-xs font-bold text-slate-400 hover:text-slate-600 uppercase tracking-wider">
                            &larr; Batalkan Perubahan
                        </a>
                        <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm rounded-xl shadow-lg shadow-amber-500/20 transition-all">
                            Terapkan Pembaruan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>