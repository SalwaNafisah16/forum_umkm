
@extends('layouts.mahasiswa')

@section('title', 'Dashboard Mahasiswa | Forum UMKM Tel-U')

@section('content')

{{-- ================= PROMO UMKM HARI INI ================= --}}
@if(isset($productsPromo) && $productsPromo->count() > 0)
<div class="mb-8">

    <div class="flex justify-between items-center mb-4">
        <div>
            <h2 class="text-xl font-black">
                Promo UMKM Hari Ini
            </h2>

            <p class="text-sm text-gray-500">
                Temukan produk menarik dari UMKM kampus.
            </p>
        </div>

        <a href="{{ route('mahasiswa.products.promo') }}"
           class="text-primary font-semibold text-sm hover:underline">
            Lihat Semua
        </a>
    </div>

    <div class="flex gap-4 overflow-x-auto pb-4">

        @foreach($productsPromo as $product)

            @php
                $diskon = 0;

                if (
                    $product->harga_promo &&
                    $product->harga_promo < $product->harga &&
                    $product->harga > 0
                ) {
                    $diskon = round(
                        (($product->harga - $product->harga_promo) / $product->harga) * 100
                    );
                }
            @endphp

            <a href="{{ route('mahasiswa.produk.show', $product->id) }}"
               class="block flex-shrink-0 w-[230px] bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">

                {{-- GAMBAR PRODUK --}}
                @if($product->gambar)
                    <img src="{{ asset('storage/' . $product->gambar) }}"
                         alt="{{ $product->nama_produk }}"
                         class="w-full h-36 object-cover">
                @else
                    <div class="w-full h-36 bg-gray-100 flex items-center justify-center text-gray-400">
                        Tidak ada gambar
                    </div>
                @endif

                <div class="p-4">

                    <span class="inline-block bg-red-50 text-red-600 text-xs font-semibold px-2 py-1 rounded mb-2">
                        Sedang Promo
                    </span>

                    {{-- NAMA PRODUK --}}
                    <h3 class="font-semibold text-gray-900">
                        {{ $product->nama_produk }}
                    </h3>

                    {{-- HARGA PRODUK --}}
                    @if($diskon > 0)
                        <div class="mt-2">
                            <p class="text-xs text-gray-400 line-through">
                                Rp{{ number_format($product->harga, 0, ',', '.') }}
                            </p>

                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="text-red-600 font-bold">
                                    Rp{{ number_format($product->harga_promo, 0, ',', '.') }}
                                </p>

                                <span class="bg-red-100 text-red-600 text-[10px] font-bold px-2 py-1 rounded">
                                    DISKON {{ $diskon }}%
                                </span>
                            </div>
                        </div>
                    @else
                        <p class="text-primary font-bold mt-2">
                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                        </p>
                    @endif

                    {{-- NAMA UMKM --}}
                    <p class="text-xs text-gray-500 mt-2">
                        {{ $product->user->name ?? 'UMKM' }}
                    </p>

                    {{-- WAKTU BERAKHIR --}}
                    <p class="text-xs text-gray-500 mt-2">
                        Berakhir:
                        {{ $product->promo_end_date->format('d-m-Y') }}
                        {{ $product->promo_end_time ? \Carbon\Carbon::parse($product->promo_end_time)->format('H:i') : '23:59' }} WIB
                    </p>

                    <p class="text-xs text-primary font-semibold mt-3">
                        Lihat Detail →
                    </p>

                </div>
            </a>

        @endforeach

    </div>
</div>
@endif


{{-- ================= PROMO MENDATANG ================= --}}
@if(isset($productsSurprise) && $productsSurprise->count() > 0)
<div class="mb-8">

    <div class="mb-5 border-l-4 border-primary pl-4">
        <h2 class="text-xl font-bold text-gray-900">
            Promo Mendatang
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Lihat penawaran menarik dari UMKM yang akan segera dimulai.
        </p>
    </div>

    <div class="flex gap-5 overflow-x-auto pb-4">

        @foreach($productsSurprise as $product)

            @php
                $diskon = 0;

                if (
                    $product->harga_promo &&
                    $product->harga_promo < $product->harga &&
                    $product->harga > 0
                ) {
                    $diskon = round(
                        (($product->harga - $product->harga_promo) / $product->harga) * 100
                    );
                }
            @endphp

            <a href="{{ route('mahasiswa.produk.show', $product->id) }}"
               class="block flex-shrink-0 w-[270px] bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-lg transition">

                {{-- GAMBAR PRODUK --}}
                @if($product->gambar)
                    <img src="{{ asset('storage/' . $product->gambar) }}"
                         alt="{{ $product->nama_produk }}"
                         class="w-full h-40 object-cover">
                @else
                    <div class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400">
                        Tidak ada gambar
                    </div>
                @endif

                <div class="p-4">

                    {{-- LABEL DAN UMKM --}}
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="bg-red-50 text-red-600 text-xs font-bold px-2 py-1 rounded">
                            PROMO MENDATANG
                        </span>

                        <span class="text-xs text-gray-500 truncate">
                            {{ $product->user->name ?? 'UMKM' }}
                        </span>
                    </div>

                    {{-- NAMA PRODUK --}}
                    <h3 class="font-bold text-gray-900 text-base">
                        {{ $product->nama_produk }}
                    </h3>

                    {{-- HARGA PROMO MENDATANG --}}
                    @if($diskon > 0)
                        <div class="mt-2">
                            <p class="text-xs text-gray-500">
                                Harga normal
                            </p>

                            <p class="text-sm text-gray-400 line-through">
                                Rp{{ number_format($product->harga, 0, ',', '.') }}
                            </p>

                            <div class="flex items-center gap-2 flex-wrap mt-1">
                                <p class="text-red-600 font-bold text-xl">
                                    Rp{{ number_format($product->harga_promo, 0, ',', '.') }}
                                </p>

                                <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded">
                                    DISKON {{ $diskon }}%
                                </span>
                            </div>

                            <p class="text-xs text-gray-500 mt-1">
                                Harga promo berlaku saat periode promosi dimulai.
                            </p>
                        </div>
                    @else
                        <p class="text-primary font-bold text-xl mt-2">
                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                        </p>
                    @endif

                    {{-- DESKRIPSI --}}
                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        {{ \Illuminate\Support\Str::limit($product->deskripsi, 85) }}
                    </p>

                    {{-- JADWAL PROMO --}}
                    <div class="mt-4 border rounded-lg overflow-hidden">

                        <div class="bg-gray-50 px-3 py-2 border-b">
                            <p class="text-xs font-bold text-gray-700">
                                JADWAL PROMOSI
                            </p>
                        </div>

                        <div class="p-3 space-y-3">

                            <div>
                                <p class="text-xs text-gray-400">
                                    Mulai promosi
                                </p>

                                <p class="text-sm font-semibold text-gray-800 mt-1">
                                    {{ $product->promo_start_date->format('d F Y') }}
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    Pukul
                                    {{ $product->promo_start_time ? \Carbon\Carbon::parse($product->promo_start_time)->format('H:i') : '00:00' }}
                                    WIB
                                </p>
                            </div>

                            <div class="border-t pt-3">
                                <p class="text-xs text-gray-400">
                                    Berakhir
                                </p>

                                <p class="text-sm font-semibold text-gray-800 mt-1">
                                    {{ $product->promo_end_date->format('d F Y') }}
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    Pukul
                                    {{ $product->promo_end_time ? \Carbon\Carbon::parse($product->promo_end_time)->format('H:i') : '23:59' }}
                                    WIB
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- STATUS PROMO --}}
                    <div class="mt-3 p-3 bg-red-50 border border-red-100 rounded-lg">
                        <p class="text-sm font-semibold text-red-700">
                            Penawaran belum dimulai
                        </p>

                        <p class="text-xs text-gray-600 mt-1">
                            Catat jadwalnya agar tidak melewatkan promo ini.
                        </p>
                    </div>

                    {{-- DETAIL --}}
                    <div class="mt-4 pt-3 border-t">
                        <p class="text-sm font-bold text-primary">
                            Lihat Detail Produk →
                        </p>
                    </div>

                </div>
            </a>

        @endforeach

    </div>
</div>
@endif

{{-- ================= FORM POSTINGAN ================= --}}
@include('partials.mahasiswa.post-form')

{{-- ================= NAVIGASI POSTINGAN ================= --}}
<div class="flex gap-8 border-b border-gray-200 px-2 mt-2">

    <a href="{{ route('dashboard.mahasiswa') }}"
       class="pb-3 pt-2 border-b-[3px] border-primary text-sm font-bold text-gray-900">
        Terbaru
    </a>

    ...
</div>

{{-- ================= DAFTAR POSTINGAN ================= --}}
<div class="flex flex-col gap-6 mt-4">

    @forelse ($posts as $post)

        @include('partials.mahasiswa.post-card', [
            'post' => $post
        ])

    @empty

        <div class="bg-white border rounded-xl p-8 text-center">
            <p class="text-gray-500">
                Belum ada postingan.
            </p>
        </div>

    @endforelse

</div>

@endsection
