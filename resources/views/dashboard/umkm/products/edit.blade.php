
@extends('layouts.umkm')

@section('title', 'Edit Produk')

@section('page-title', 'Edit Produk')
@section('page-desc', 'Perbarui informasi produk UMKM')

@section('content')

<a href="{{ route('umkm.products.index') }}"
   class="inline-flex mb-6 items-center gap-2 text-sm text-gray-600 hover:text-primary">
    ← Kembali ke Katalog
</a>

<form method="POST"
      action="{{ route('umkm.products.update', $product->id) }}"
      enctype="multipart/form-data"
      class="bg-white border rounded-xl p-6 max-w-xl">

    @csrf
    @method('PUT')

    {{-- NAMA PRODUK --}}
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nama Produk</label>
        <input type="text"
               name="nama_produk"
               value="{{ old('nama_produk', $product->nama_produk) }}"
               class="w-full rounded-lg border-gray-300"
               required>

        @error('nama_produk')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- HARGA NORMAL --}}
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Harga Normal (Rp)</label>
        <input type="number"
               name="harga"
               min="1"
               value="{{ old('harga', $product->harga) }}"
               class="w-full rounded-lg border-gray-300"
               required>

        @error('harga')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- STOK --}}
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Stok</label>
        <input type="number"
               name="stok"
               min="0"
               value="{{ old('stok', $product->stok) }}"
               class="w-full rounded-lg border-gray-300"
               required>

        @error('stok')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- GAMBAR --}}
    <div class="mb-4">
        <label class="block text-sm font-medium mb-2">Gambar Produk</label>

        @if($product->gambar)
            <img src="{{ asset('storage/'.$product->gambar) }}"
                 class="w-32 h-32 object-cover rounded-lg mb-2 border">
        @endif

        <input type="file"
               name="gambar"
               accept="image/*">

        @error('gambar')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- DESKRIPSI --}}
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea name="deskripsi"
                  rows="3"
                  class="w-full rounded-lg border-gray-300"
                  required>{{ old('deskripsi', $product->deskripsi) }}</textarea>

        @error('deskripsi')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- INFORMASI PROMOSI --}}
    <div class="mb-6 p-4 border border-red-200 rounded-xl bg-red-50">

        <h3 class="font-bold text-gray-800 mb-4">
            📢 Informasi Promosi
        </h3>

        <label class="flex items-start gap-3 cursor-pointer">
            <input type="hidden" name="is_promo" value="0">

            <input type="checkbox"
                   id="is_promo"
                   name="is_promo"
                   value="1"
                   {{ old('is_promo', $product->is_promo) ? 'checked' : '' }}
                   class="mt-1 w-5 h-5 accent-red-600">

            <span>
                <span class="block font-semibold text-gray-800">
                    Tandai Produk Sedang Promo
                </span>

                <span class="block text-sm text-gray-600 mt-1">
                    Aktifkan jika produk memiliki harga khusus atau penawaran promo.
                </span>
            </span>
        </label>

        @error('is_promo')
            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
        @enderror

        <div id="promo-period"
             class="mt-5 grid gap-4 {{ old('is_promo', $product->is_promo) ? '' : 'hidden' }}">

            {{-- HARGA PROMO --}}
            <div>
                <label class="block text-sm font-medium mb-1">
                    Harga Promo (Rp)
                </label>

                <input type="number"
                       name="harga_promo"
                       min="1"
                       value="{{ old('harga_promo', $product->harga_promo) }}"
                       placeholder="Masukkan harga setelah diskon"
                       class="w-full rounded-lg border-gray-300">

                @error('harga_promo')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror

                <p class="text-xs text-gray-500 mt-1">
                    Harga promo harus lebih rendah dari harga normal.
                </p>
            </div>

            {{-- TANGGAL MULAI --}}
            <div>
                <label class="block text-sm font-medium mb-1">
                    Tanggal Mulai Promosi
                </label>

                <input type="date"
                       name="promo_start_date"
                       value="{{ old('promo_start_date', $product->promo_start_date?->format('Y-m-d')) }}"
                       class="w-full rounded-lg border-gray-300">

                @error('promo_start_date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- JAM MULAI --}}
            <div>
                <label class="block text-sm font-medium mb-1">
                    Jam Mulai Promo
                </label>

                <input type="time"
                       name="promo_start_time"
                       value="{{ old('promo_start_time', $product->promo_start_time ? substr($product->promo_start_time, 0, 5) : '') }}"
                       class="w-full rounded-lg border-gray-300">

                @error('promo_start_time')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- TANGGAL BERAKHIR --}}
            <div>
                <label class="block text-sm font-medium mb-1">
                    Tanggal Berakhir Promosi
                </label>

                <input type="date"
                       name="promo_end_date"
                       value="{{ old('promo_end_date', $product->promo_end_date?->format('Y-m-d')) }}"
                       class="w-full rounded-lg border-gray-300">

                @error('promo_end_date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- JAM BERAKHIR --}}
            <div>
                <label class="block text-sm font-medium mb-1">
                    Jam Berakhir Promo
                </label>

                <input type="time"
                       name="promo_end_time"
                       value="{{ old('promo_end_time', $product->promo_end_time ? substr($product->promo_end_time, 0, 5) : '') }}"
                       class="w-full rounded-lg border-gray-300">

                @error('promo_end_time')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

    {{-- STATUS PRODUK --}}
    <div class="mb-6">
        <label class="block text-sm font-medium mb-1">Status Produk</label>

        <select name="status" class="w-full rounded-lg border-gray-300">
            <option value="aktif"
                {{ old('status', $product->status) === 'aktif' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="nonaktif"
                {{ old('status', $product->status) === 'nonaktif' ? 'selected' : '' }}>
                Nonaktif
            </option>
        </select>
    </div>

    {{-- TOMBOL SIMPAN --}}
    <button type="submit"
            class="bg-primary text-white px-6 py-2 rounded-lg font-semibold hover:opacity-90">
        Simpan Perubahan
    </button>

</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const promoCheckbox = document.getElementById('is_promo');
        const promoPeriod = document.getElementById('promo-period');

        promoCheckbox.addEventListener('change', function () {
            promoPeriod.classList.toggle('hidden', !this.checked);
        });
    });
</script>

@endsection
