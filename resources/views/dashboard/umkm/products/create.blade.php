
<!-- DETAIL PENJUALAN -->
<div class="p-6 border-b">
    <h3 class="flex items-center gap-2 font-bold text-lg mb-6">
        <span class="material-symbols-outlined text-primary">sell</span>
        Detail Penjualan
    </h3>

    <div class="grid md:grid-cols-2 gap-6">

        {{-- HARGA NORMAL --}}
        <div>
            <label class="block text-sm font-bold mb-2">
                Harga Normal (Rp)
            </label>

            <input type="number"
                   name="harga"
                   value="{{ old('harga') }}"
                   min="0"
                   class="w-full rounded-lg border px-4 py-3"
                   required>

            @error('harga')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- HARGA PROMO --}}
        <div>
            <label class="block text-sm font-bold mb-2">
                Harga Promo (Rp)
            </label>

            <input type="number"
                   name="harga_promo"
                   value="{{ old('harga_promo') }}"
                   min="0"
                   class="w-full rounded-lg border px-4 py-3"
                   placeholder="Kosongkan jika tidak ada diskon">

            @error('harga_promo')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror

            <p class="text-xs text-gray-500 mt-1">
                Isi jika produk memiliki harga khusus promo.
            </p>
        </div>

        {{-- STOK --}}
        <div>
            <label class="block text-sm font-bold mb-2">
                Stok
            </label>

            <input type="number"
                   name="stok"
                   value="{{ old('stok') }}"
                   min="0"
                   class="w-full rounded-lg border px-4 py-3"
                   required>

            @error('stok')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>
