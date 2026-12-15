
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

        @include('partials.mahasiswa.product-card', ['product' => $product])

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
