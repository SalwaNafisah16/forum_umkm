
@extends('layouts.mahasiswa')

@section('title', 'Produk Promo UMKM')

@section('content')

<div class="mb-8">
    <a href="{{ route('dashboard.mahasiswa') }}"
       class="text-primary text-sm font-semibold hover:underline">
        ← Kembali ke Beranda
    </a>

    <h1 class="text-2xl font-black mt-4">
        🔥 Semua Produk Promo
    </h1>

    <p class="text-gray-500 mt-1">
        Temukan berbagai penawaran menarik dari UMKM kampus.
    </p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

    @forelse($products as $product)

        <div class="bg-white rounded-xl border overflow-hidden shadow-sm">

            @if($product->gambar)
                <img src="{{ asset('storage/' . $product->gambar) }}"
                     alt="{{ $product->nama_produk }}"
                     class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400">
                    Tidak ada gambar
                </div>
            @endif

            <div class="p-5">

                <span class="inline-block bg-red-100 text-red-600 text-xs font-bold px-3 py-1 rounded-full mb-3">
                    🔥 SEDANG PROMO
                </span>

                <h2 class="font-bold text-lg">
                    {{ $product->nama_produk }}
                </h2>

                <p class="text-primary font-black text-lg mt-2">
                    Rp{{ number_format($product->harga, 0, ',', '.') }}
                </p>

                <p class="text-sm text-gray-500 mt-2">
                    UMKM: {{ $product->user->name ?? 'UMKM' }}
                </p>

                <a href="{{ route('mahasiswa.produk.show', $product->id) }}"
                   class="block text-center bg-primary text-white rounded-lg py-2 mt-4 font-semibold hover:bg-red-700">
                    Lihat Detail
                </a>

            </div>
        </div>

    @empty

        <div class="col-span-full text-center bg-white border rounded-xl p-10">
            <p class="text-gray-500">
                Belum ada produk yang sedang promo.
            </p>
        </div>

    @endforelse

</div>

<div class="mt-8">
    {{ $products->links() }}
</div>

@endsection
